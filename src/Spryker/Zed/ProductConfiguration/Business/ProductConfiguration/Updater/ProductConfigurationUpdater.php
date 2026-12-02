<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Updater;

use ArrayObject;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;
use Spryker\Zed\Kernel\Persistence\EntityManager\TransactionTrait;
use Spryker\Zed\ProductConfiguration\Business\Exception\ProductConfigurationNotFoundException;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationDefaultDisplayDataExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationStoredValueExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper\ProductConfigurationGrouperInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader\ProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\ProductConfigurationValidatorInterface;
use Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationEntityManagerInterface;

class ProductConfigurationUpdater implements ProductConfigurationUpdaterInterface
{
    use TransactionTrait;

    protected const string GLOSSARY_KEY_PRODUCT_CONFIGURATION_NOT_FOUND = 'product_configuration.validation.product_configuration_not_found';

    public function __construct(
        protected ProductConfigurationReaderInterface $productConfigurationReader,
        protected ProductConfigurationStoredValueExpanderInterface $productConfigurationStoredValueExpander,
        protected ProductConfigurationValidatorInterface $productConfigurationValidator,
        protected ProductConfigurationDefaultDisplayDataExpanderInterface $productConfigurationDefaultDisplayDataExpander,
        protected ProductConfigurationGrouperInterface $productConfigurationGrouper,
        protected ProductConfigurationEntityManagerInterface $productConfigurationEntityManager
    ) {
    }

    public function updateProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer {
        $this->assertRequiredFields($productConfigurationCollectionRequestTransfer);

        $storedProductConfigurationTransfers = $this->productConfigurationReader
            ->getStoredProductConfigurationTransfersIndexedById($productConfigurationCollectionRequestTransfer->getProductConfigurations());

        $productConfigurationCollectionRequestTransfer = $this->productConfigurationStoredValueExpander
            ->expandWithStoredValues($productConfigurationCollectionRequestTransfer, $storedProductConfigurationTransfers);

        $productConfigurationCollectionResponseTransfer = $this->productConfigurationValidator->validateCollection(
            $productConfigurationCollectionRequestTransfer,
            $this->addProductConfigurationNotFoundErrors(
                (new ProductConfigurationCollectionResponseTransfer())->setProductConfigurations($productConfigurationCollectionRequestTransfer->getProductConfigurations()),
                $this->getNotStoredEntityIdentifiers($productConfigurationCollectionRequestTransfer->getProductConfigurations(), $storedProductConfigurationTransfers),
            ),
        );

        $isTransactional = $productConfigurationCollectionRequestTransfer->getIsTransactional() !== false;
        if ($isTransactional && $productConfigurationCollectionResponseTransfer->getErrors()->count()) {
            return $productConfigurationCollectionResponseTransfer;
        }

        $validProductConfigurationTransfers = $this->productConfigurationGrouper
            ->getValidProductConfigurationTransfers($productConfigurationCollectionResponseTransfer);

        try {
            $updatedProductConfigurationTransfers = $this->getTransactionHandler()->handleTransaction(
                function () use ($validProductConfigurationTransfers, $isTransactional): array {
                    return $this->executeUpdateProductConfigurationCollectionTransaction($validProductConfigurationTransfers, $isTransactional);
                },
            );
        } catch (ProductConfigurationNotFoundException $productConfigurationNotFoundException) {
            return $this->addProductConfigurationNotFoundErrors(
                $productConfigurationCollectionResponseTransfer,
                $productConfigurationNotFoundException->getEntityIdentifiers(),
            );
        }

        $productConfigurationCollectionResponseTransfer = $this->addProductConfigurationNotFoundErrors(
            $productConfigurationCollectionResponseTransfer,
            $this->getNotUpdatedEntityIdentifiers($validProductConfigurationTransfers->getArrayCopy(), $updatedProductConfigurationTransfers),
        );

        return $productConfigurationCollectionResponseTransfer->setProductConfigurations(
            $this->productConfigurationGrouper->mergePersistedProductConfigurationTransfers(
                $productConfigurationCollectionResponseTransfer->getProductConfigurations(),
                $updatedProductConfigurationTransfers,
            ),
        );
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @throws \Spryker\Zed\ProductConfiguration\Business\Exception\ProductConfigurationNotFoundException
     *
     * @return array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    protected function executeUpdateProductConfigurationCollectionTransaction(
        ArrayObject $productConfigurationTransfers,
        bool $isTransactional
    ): array {
        $expandedProductConfigurationTransfers = [];
        foreach ($productConfigurationTransfers as $entityIdentifier => $productConfigurationTransfer) {
            $expandedProductConfigurationTransfers[$entityIdentifier] = $this->productConfigurationDefaultDisplayDataExpander
                ->expandProductConfigurationWithDefaultDisplayData($productConfigurationTransfer);
        }

        $updatedProductConfigurationTransfers = $this->productConfigurationEntityManager->updateProductConfigurations($expandedProductConfigurationTransfers);
        $notUpdatedEntityIdentifiers = $this->getNotUpdatedEntityIdentifiers($expandedProductConfigurationTransfers, $updatedProductConfigurationTransfers);

        if ($isTransactional && $notUpdatedEntityIdentifiers !== []) {
            throw new ProductConfigurationNotFoundException($notUpdatedEntityIdentifiers);
        }

        return $updatedProductConfigurationTransfers;
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     * @param array<int, \Generated\Shared\Transfer\ProductConfigurationTransfer> $storedProductConfigurationTransfers
     *
     * @return list<string>
     */
    protected function getNotStoredEntityIdentifiers(ArrayObject $productConfigurationTransfers, array $storedProductConfigurationTransfers): array
    {
        $entityIdentifiers = [];

        foreach ($productConfigurationTransfers as $entityIdentifier => $productConfigurationTransfer) {
            if (isset($storedProductConfigurationTransfers[$productConfigurationTransfer->getIdProductConfigurationOrFail()])) {
                continue;
            }

            $entityIdentifiers[] = (string)$entityIdentifier;
        }

        return $entityIdentifiers;
    }

    /**
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $updatedProductConfigurationTransfers
     *
     * @return list<string>
     */
    protected function getNotUpdatedEntityIdentifiers(array $productConfigurationTransfers, array $updatedProductConfigurationTransfers): array
    {
        return array_map('strval', array_keys(array_diff_key($productConfigurationTransfers, $updatedProductConfigurationTransfers)));
    }

    /**
     * @param list<string> $entityIdentifiers
     */
    protected function addProductConfigurationNotFoundErrors(
        ProductConfigurationCollectionResponseTransfer $productConfigurationCollectionResponseTransfer,
        array $entityIdentifiers
    ): ProductConfigurationCollectionResponseTransfer {
        foreach ($entityIdentifiers as $entityIdentifier) {
            $productConfigurationCollectionResponseTransfer->addError(
                (new ErrorTransfer())
                    ->setMessage(static::GLOSSARY_KEY_PRODUCT_CONFIGURATION_NOT_FOUND)
                    ->setEntityIdentifier($entityIdentifier),
            );
        }

        return $productConfigurationCollectionResponseTransfer;
    }

    protected function assertRequiredFields(ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer): void
    {
        $productConfigurationCollectionRequestTransfer->requireProductConfigurations();

        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $productConfigurationTransfer) {
            $productConfigurationTransfer->requireIdProductConfiguration();
        }
    }
}
