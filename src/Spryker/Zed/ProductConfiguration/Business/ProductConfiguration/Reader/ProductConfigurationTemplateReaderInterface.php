<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader;

use Generated\Shared\Transfer\ProductConfigurationTemplateCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCriteriaTransfer;

interface ProductConfigurationTemplateReaderInterface
{
    public function getProductConfigurationTemplateCollection(
        ProductConfigurationTemplateCriteriaTransfer $productConfigurationTemplateCriteriaTransfer
    ): ProductConfigurationTemplateCollectionTransfer;
}
