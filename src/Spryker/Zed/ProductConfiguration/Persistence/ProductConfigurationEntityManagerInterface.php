<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Persistence;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ProductConfigurationEntityManagerInterface
{
    public function createProductConfiguration(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer;

    /**
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function updateProductConfigurations(array $productConfigurationTransfers): array;
}
