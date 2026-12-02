<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;

interface ProductConfigurationGrouperInterface
{
    /**
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function getValidProductConfigurationTransfers(
        ProductConfigurationCollectionResponseTransfer $productConfigurationCollectionResponseTransfer
    ): ArrayObject;

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $persistedProductConfigurationTransfers
     *
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function mergePersistedProductConfigurationTransfers(
        ArrayObject $productConfigurationTransfers,
        array $persistedProductConfigurationTransfers
    ): ArrayObject;
}
