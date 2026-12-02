<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader;

use Generated\Shared\Transfer\ProductConfigurationTemplateCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCriteriaTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateFileTransfer;

class ProductConfigurationTemplateReader implements ProductConfigurationTemplateReaderInterface
{
    /**
     * @param list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface> $productConfigurationTemplatePlugins
     */
    public function __construct(protected array $productConfigurationTemplatePlugins)
    {
    }

    public function getProductConfigurationTemplateCollection(
        ProductConfigurationTemplateCriteriaTransfer $productConfigurationTemplateCriteriaTransfer
    ): ProductConfigurationTemplateCollectionTransfer {
        $configuratorKeys = $productConfigurationTemplateCriteriaTransfer->getProductConfigurationTemplateConditions()?->getConfiguratorKeys() ?? [];
        $productConfigurationTemplateCollectionTransfer = new ProductConfigurationTemplateCollectionTransfer();

        foreach ($this->productConfigurationTemplatePlugins as $productConfigurationTemplatePlugin) {
            $configuratorKey = $productConfigurationTemplatePlugin->getConfiguratorKey();

            if ($configuratorKeys !== [] && !in_array($configuratorKey, $configuratorKeys, true)) {
                continue;
            }

            $productConfigurationTemplateCollectionTransfer->addProductConfigurationTemplateFile(
                (new ProductConfigurationTemplateFileTransfer())
                    ->setConfiguratorKey($configuratorKey)
                    ->setFilePath($productConfigurationTemplatePlugin->getTemplateFilePath()),
            );
        }

        return $productConfigurationTemplateCollectionTransfer;
    }
}
