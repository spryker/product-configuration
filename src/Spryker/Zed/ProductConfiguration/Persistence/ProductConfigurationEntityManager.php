<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Persistence;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Orm\Zed\ProductConfiguration\Persistence\SpyProductConfiguration;
use Spryker\Zed\Kernel\Persistence\AbstractEntityManager;

/**
 * @method \Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationPersistenceFactory getFactory()
 */
class ProductConfigurationEntityManager extends AbstractEntityManager implements ProductConfigurationEntityManagerInterface
{
    public function createProductConfiguration(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer
    {
        $productConfigurationMapper = $this->getFactory()->createProductConfigurationMapper();

        $productConfigurationEntity = $productConfigurationMapper->mapProductConfigurationTransferToProductConfigurationEntity(
            $productConfigurationTransfer,
            new SpyProductConfiguration(),
        );
        $productConfigurationEntity->save();

        return $productConfigurationMapper->mapProductConfigurationEntityToProductConfigurationTransfer(
            $productConfigurationEntity,
            $productConfigurationTransfer,
        );
    }

    /**
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function updateProductConfigurations(array $productConfigurationTransfers): array
    {
        $productConfigurationEntities = $this->getProductConfigurationEntitiesIndexedById($productConfigurationTransfers);
        $productConfigurationMapper = $this->getFactory()->createProductConfigurationMapper();

        $updatedProductConfigurationTransfers = [];
        foreach ($productConfigurationTransfers as $key => $productConfigurationTransfer) {
            $productConfigurationEntity = $productConfigurationEntities[$productConfigurationTransfer->getIdProductConfigurationOrFail()] ?? null;

            if ($productConfigurationEntity === null) {
                continue;
            }

            $productConfigurationEntity = $productConfigurationMapper->mapProductConfigurationTransferToProductConfigurationEntity(
                $productConfigurationTransfer,
                $productConfigurationEntity,
            );
            $productConfigurationEntity->save();

            $updatedProductConfigurationTransfers[$key] = $productConfigurationMapper->mapProductConfigurationEntityToProductConfigurationTransfer(
                $productConfigurationEntity,
                $productConfigurationTransfer,
            );
        }

        return $updatedProductConfigurationTransfers;
    }

    /**
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<int, \Orm\Zed\ProductConfiguration\Persistence\SpyProductConfiguration>
     */
    protected function getProductConfigurationEntitiesIndexedById(array $productConfigurationTransfers): array
    {
        $productConfigurationIds = [];
        foreach ($productConfigurationTransfers as $productConfigurationTransfer) {
            $productConfigurationIds[] = $productConfigurationTransfer->getIdProductConfigurationOrFail();
        }

        if ($productConfigurationIds === []) {
            return [];
        }

        $productConfigurationEntities = $this->getFactory()
            ->createProductConfigurationQuery()
            ->filterByIdProductConfiguration_In($productConfigurationIds)
            ->find();

        $indexedProductConfigurationEntities = [];
        foreach ($productConfigurationEntities as $productConfigurationEntity) {
            $indexedProductConfigurationEntities[$productConfigurationEntity->getIdProductConfiguration()] = $productConfigurationEntity;
        }

        return $indexedProductConfigurationEntities;
    }
}
