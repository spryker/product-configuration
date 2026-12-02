<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander;

use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;

interface ProductConfigurationStoredValueExpanderInterface
{
    /**
     * @param array<int, \Generated\Shared\Transfer\ProductConfigurationTransfer> $storedProductConfigurationTransfers Indexed by the ID of the product configuration.
     */
    public function expandWithStoredValues(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer,
        array $storedProductConfigurationTransfers
    ): ProductConfigurationCollectionRequestTransfer;
}
