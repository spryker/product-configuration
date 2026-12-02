<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;
use Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationRepositoryInterface;

class ProductConfigurationReader implements ProductConfigurationReaderInterface
{
    protected ProductConfigurationRepositoryInterface $productConfigurationRepository;

    public function __construct(
        ProductConfigurationRepositoryInterface $productConfigurationRepository
    ) {
        $this->productConfigurationRepository = $productConfigurationRepository;
    }

    public function getProductConfigurationCollection(
        ProductConfigurationCriteriaTransfer $productConfigurationCriteriaTransfer
    ): ProductConfigurationCollectionTransfer {
        return $this->productConfigurationRepository
            ->getProductConfigurationCollection($productConfigurationCriteriaTransfer);
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<int, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function getStoredProductConfigurationTransfersIndexedById(ArrayObject $productConfigurationTransfers): array
    {
        $productConfigurationIds = [];
        foreach ($productConfigurationTransfers as $productConfigurationTransfer) {
            $productConfigurationIds[] = $productConfigurationTransfer->getIdProductConfigurationOrFail();
        }

        if ($productConfigurationIds === []) {
            return [];
        }

        $productConfigurationCollectionTransfer = $this->productConfigurationRepository->getProductConfigurationCollection(
            (new ProductConfigurationCriteriaTransfer())->setProductConfigurationConditions(
                (new ProductConfigurationConditionsTransfer())->setProductConfigurationIds($productConfigurationIds),
            ),
        );

        $storedProductConfigurationTransfers = [];
        foreach ($productConfigurationCollectionTransfer->getProductConfigurations() as $storedProductConfigurationTransfer) {
            $storedProductConfigurationTransfers[$storedProductConfigurationTransfer->getIdProductConfigurationOrFail()] = $storedProductConfigurationTransfer;
        }

        return $storedProductConfigurationTransfers;
    }
}
