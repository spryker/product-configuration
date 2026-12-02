<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander;

use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

class ProductConfigurationConfiguratorKeyExpander implements ProductConfigurationConfiguratorKeyExpanderInterface
{
    /**
     * @param list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface> $productConfigurationConfiguratorKeyResolverPlugins
     */
    public function __construct(protected array $productConfigurationConfiguratorKeyResolverPlugins)
    {
    }

    public function expandProductConfigurationCollectionWithConfiguratorKeys(
        ProductConfigurationCollectionTransfer $productConfigurationCollectionTransfer
    ): ProductConfigurationCollectionTransfer {
        foreach ($productConfigurationCollectionTransfer->getProductConfigurations() as $productConfigurationTransfer) {
            $this->expandProductConfigurationWithConfiguratorKey($productConfigurationTransfer);
        }

        return $productConfigurationCollectionTransfer;
    }

    protected function expandProductConfigurationWithConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer
    {
        if ($productConfigurationTransfer->getConfiguratorKey() !== null) {
            return $productConfigurationTransfer;
        }

        foreach ($this->productConfigurationConfiguratorKeyResolverPlugins as $productConfigurationConfiguratorKeyResolverPlugin) {
            $configuratorKey = $productConfigurationConfiguratorKeyResolverPlugin->findConfiguratorKey($productConfigurationTransfer);

            if ($configuratorKey !== null) {
                return $productConfigurationTransfer->setConfiguratorKey($configuratorKey);
            }
        }

        return $productConfigurationTransfer;
    }
}
