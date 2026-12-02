<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Creator;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;
use Spryker\Zed\Kernel\Persistence\EntityManager\TransactionTrait;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationDefaultDisplayDataExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper\ProductConfigurationGrouperInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\ProductConfigurationValidatorInterface;
use Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationEntityManagerInterface;

class ProductConfigurationCreator implements ProductConfigurationCreatorInterface
{
    use TransactionTrait;

    public function __construct(
        protected ProductConfigurationValidatorInterface $productConfigurationValidator,
        protected ProductConfigurationDefaultDisplayDataExpanderInterface $productConfigurationDefaultDisplayDataExpander,
        protected ProductConfigurationGrouperInterface $productConfigurationGrouper,
        protected ProductConfigurationEntityManagerInterface $productConfigurationEntityManager
    ) {
    }

    public function createProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer {
        $this->assertRequiredFields($productConfigurationCollectionRequestTransfer);

        $productConfigurationCollectionResponseTransfer = $this->productConfigurationValidator
            ->validateCollection($productConfigurationCollectionRequestTransfer);

        $isTransactional = $productConfigurationCollectionRequestTransfer->getIsTransactional() !== false;
        if ($isTransactional && $productConfigurationCollectionResponseTransfer->getErrors()->count()) {
            return $productConfigurationCollectionResponseTransfer;
        }

        $validProductConfigurationTransfers = $this->productConfigurationGrouper
            ->getValidProductConfigurationTransfers($productConfigurationCollectionResponseTransfer);

        $persistedProductConfigurationTransfers = $this->getTransactionHandler()->handleTransaction(function () use ($validProductConfigurationTransfers): array {
            return $this->executeCreateProductConfigurationCollectionTransaction($validProductConfigurationTransfers);
        });

        return $productConfigurationCollectionResponseTransfer->setProductConfigurations(
            $this->productConfigurationGrouper->mergePersistedProductConfigurationTransfers(
                $productConfigurationCollectionResponseTransfer->getProductConfigurations(),
                $persistedProductConfigurationTransfers,
            ),
        );
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    protected function executeCreateProductConfigurationCollectionTransaction(ArrayObject $productConfigurationTransfers): array
    {
        $persistedProductConfigurationTransfers = [];

        foreach ($productConfigurationTransfers as $entityIdentifier => $productConfigurationTransfer) {
            $productConfigurationTransfer = $this->productConfigurationDefaultDisplayDataExpander
                ->expandProductConfigurationWithDefaultDisplayData($productConfigurationTransfer);

            $persistedProductConfigurationTransfers[$entityIdentifier] = $this->productConfigurationEntityManager
                ->createProductConfiguration($productConfigurationTransfer);
        }

        return $persistedProductConfigurationTransfers;
    }

    protected function assertRequiredFields(ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer): void
    {
        $productConfigurationCollectionRequestTransfer->requireProductConfigurations();

        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $productConfigurationTransfer) {
            $productConfigurationTransfer
                ->requireFkProduct()
                ->requireConfiguratorKey();
        }
    }
}
