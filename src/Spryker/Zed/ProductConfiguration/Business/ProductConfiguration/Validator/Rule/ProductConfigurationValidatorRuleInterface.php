<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;

interface ProductConfigurationValidatorRuleInterface
{
    public function validate(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ErrorCollectionTransfer;
}
