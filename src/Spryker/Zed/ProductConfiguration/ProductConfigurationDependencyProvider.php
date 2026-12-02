<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration;

use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\ProductConfiguration\ProductConfigurationConfig getConfig()
 */
class ProductConfigurationDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string FACADE_PRODUCT = 'FACADE_PRODUCT';

    public const string PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY = 'PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY';

    public const string PLUGINS_PRODUCT_CONFIGURATION_DEFAULT_DISPLAY_DATA_STRATEGY = 'PLUGINS_PRODUCT_CONFIGURATION_DEFAULT_DISPLAY_DATA_STRATEGY';

    public const string PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE = 'PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE';

    public const string PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER = 'PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addProductFacade($container);
        $container = $this->addProductConfigurationValidatorStrategyPlugins($container);
        $container = $this->addProductConfigurationDefaultDisplayDataStrategyPlugins($container);
        $container = $this->addProductConfigurationTemplatePlugins($container);
        $container = $this->addProductConfigurationConfiguratorKeyResolverPlugins($container);

        return $container;
    }

    protected function addProductFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT, function (Container $container) {
            return $container->getLocator()->product()->facade();
        });

        return $container;
    }

    protected function addProductConfigurationValidatorStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY, function () {
            return $this->getProductConfigurationValidatorStrategyPlugins();
        });

        return $container;
    }

    protected function addProductConfigurationDefaultDisplayDataStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_CONFIGURATION_DEFAULT_DISPLAY_DATA_STRATEGY, function () {
            return $this->getProductConfigurationDefaultDisplayDataStrategyPlugins();
        });

        return $container;
    }

    protected function addProductConfigurationTemplatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE, function () {
            return $this->getProductConfigurationTemplatePlugins();
        });

        return $container;
    }

    protected function addProductConfigurationConfiguratorKeyResolverPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER, function () {
            return $this->getProductConfigurationConfiguratorKeyResolverPlugins();
        });

        return $container;
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface>
     */
    protected function getProductConfigurationValidatorStrategyPlugins(): array
    {
        return [];
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface>
     */
    protected function getProductConfigurationDefaultDisplayDataStrategyPlugins(): array
    {
        return [];
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface>
     */
    protected function getProductConfigurationTemplatePlugins(): array
    {
        return [];
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface>
     */
    protected function getProductConfigurationConfiguratorKeyResolverPlugins(): array
    {
        return [];
    }
}
