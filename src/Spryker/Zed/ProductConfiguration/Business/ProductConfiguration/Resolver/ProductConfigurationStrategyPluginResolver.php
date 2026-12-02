<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;

class ProductConfigurationStrategyPluginResolver implements ProductConfigurationStrategyPluginResolverInterface
{
    /**
     * @param list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface> $productConfigurationValidatorStrategyPlugins
     * @param list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface> $productConfigurationDefaultDisplayDataStrategyPlugins
     */
    public function __construct(
        protected array $productConfigurationValidatorStrategyPlugins,
        protected array $productConfigurationDefaultDisplayDataStrategyPlugins
    ) {
    }

    public function findValidatorStrategyPlugin(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ?ProductConfigurationValidatorStrategyPluginInterface {
        foreach ($this->productConfigurationValidatorStrategyPlugins as $productConfigurationValidatorStrategyPlugin) {
            if ($productConfigurationValidatorStrategyPlugin->isApplicable($productConfigurationTransfer)) {
                return $productConfigurationValidatorStrategyPlugin;
            }
        }

        return null;
    }

    public function findDefaultDisplayDataStrategyPlugin(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ?ProductConfigurationDefaultDisplayDataStrategyPluginInterface {
        foreach ($this->productConfigurationDefaultDisplayDataStrategyPlugins as $productConfigurationDefaultDisplayDataStrategyPlugin) {
            if ($productConfigurationDefaultDisplayDataStrategyPlugin->isApplicable($productConfigurationTransfer)) {
                return $productConfigurationDefaultDisplayDataStrategyPlugin;
            }
        }

        return null;
    }
}
