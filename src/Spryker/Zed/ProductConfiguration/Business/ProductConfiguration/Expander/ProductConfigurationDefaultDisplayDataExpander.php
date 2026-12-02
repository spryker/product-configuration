<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver\ProductConfigurationStrategyPluginResolverInterface;

class ProductConfigurationDefaultDisplayDataExpander implements ProductConfigurationDefaultDisplayDataExpanderInterface
{
    public function __construct(
        protected ProductConfigurationStrategyPluginResolverInterface $productConfigurationStrategyPluginResolver
    ) {
    }

    public function expandProductConfigurationWithDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer
    {
        $productConfigurationDefaultDisplayDataStrategyPlugin = $this->productConfigurationStrategyPluginResolver
            ->findDefaultDisplayDataStrategyPlugin($productConfigurationTransfer);

        if ($productConfigurationDefaultDisplayDataStrategyPlugin === null) {
            return $productConfigurationTransfer;
        }

        return $productConfigurationTransfer->setDefaultDisplayData(
            $productConfigurationDefaultDisplayDataStrategyPlugin->getDefaultDisplayData($productConfigurationTransfer),
        );
    }
}
