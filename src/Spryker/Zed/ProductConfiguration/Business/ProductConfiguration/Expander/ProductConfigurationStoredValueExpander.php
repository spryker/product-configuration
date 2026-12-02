<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander;

use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

class ProductConfigurationStoredValueExpander implements ProductConfigurationStoredValueExpanderInterface
{
    /**
     * @param array<int, \Generated\Shared\Transfer\ProductConfigurationTransfer> $storedProductConfigurationTransfers
     */
    public function expandWithStoredValues(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer,
        array $storedProductConfigurationTransfers
    ): ProductConfigurationCollectionRequestTransfer {
        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $productConfigurationTransfer) {
            $storedProductConfigurationTransfer = $storedProductConfigurationTransfers[$productConfigurationTransfer->getIdProductConfigurationOrFail()] ?? null;

            if ($storedProductConfigurationTransfer === null) {
                continue;
            }

            $this->expandProductConfigurationWithStoredValues($productConfigurationTransfer, $storedProductConfigurationTransfer);
        }

        return $productConfigurationCollectionRequestTransfer;
    }

    protected function expandProductConfigurationWithStoredValues(
        ProductConfigurationTransfer $productConfigurationTransfer,
        ProductConfigurationTransfer $storedProductConfigurationTransfer
    ): ProductConfigurationTransfer {
        $requestedValues = $productConfigurationTransfer->modifiedToArray();

        return $productConfigurationTransfer
            ->fromArray($storedProductConfigurationTransfer->toArray(), true)
            ->fromArray($requestedValues, true);
    }
}
