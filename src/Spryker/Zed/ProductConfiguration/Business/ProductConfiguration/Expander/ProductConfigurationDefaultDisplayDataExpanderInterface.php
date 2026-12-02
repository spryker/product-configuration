<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ProductConfigurationDefaultDisplayDataExpanderInterface
{
    public function expandProductConfigurationWithDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer;
}
