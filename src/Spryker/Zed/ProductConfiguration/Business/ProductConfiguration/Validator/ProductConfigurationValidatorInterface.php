<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator;

use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;

interface ProductConfigurationValidatorInterface
{
    public function validateCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer,
        ?ProductConfigurationCollectionResponseTransfer $productConfigurationCollectionResponseTransfer = null
    ): ProductConfigurationCollectionResponseTransfer;
}
