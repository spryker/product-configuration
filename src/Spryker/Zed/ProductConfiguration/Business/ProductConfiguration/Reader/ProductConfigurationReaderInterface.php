<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;

interface ProductConfigurationReaderInterface
{
    public function getProductConfigurationCollection(
        ProductConfigurationCriteriaTransfer $productConfigurationCriteriaTransfer
    ): ProductConfigurationCollectionTransfer;

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<int, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function getStoredProductConfigurationTransfersIndexedById(ArrayObject $productConfigurationTransfers): array;
}
