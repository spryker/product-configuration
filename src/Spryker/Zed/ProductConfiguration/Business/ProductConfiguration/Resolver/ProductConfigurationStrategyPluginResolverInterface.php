<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;

interface ProductConfigurationStrategyPluginResolverInterface
{
    public function findValidatorStrategyPlugin(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ?ProductConfigurationValidatorStrategyPluginInterface;

    public function findDefaultDisplayDataStrategyPlugin(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ?ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
}
