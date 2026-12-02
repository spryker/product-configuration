<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Extractor;

use ArrayObject;

class ProductConfigurationExtractor implements ProductConfigurationExtractorInterface
{
    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     *
     * @return list<int>
     */
    public function extractProductConcreteIds(ArrayObject $productConfigurationTransfers): array
    {
        $productConcreteIds = [];

        foreach ($productConfigurationTransfers as $productConfigurationTransfer) {
            $productConcreteIds[$productConfigurationTransfer->getFkProductOrFail()] = $productConfigurationTransfer->getFkProductOrFail();
        }

        return array_values($productConcreteIds);
    }
}
