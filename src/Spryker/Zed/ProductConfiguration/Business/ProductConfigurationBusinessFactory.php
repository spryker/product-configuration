<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Creator\ProductConfigurationCreator;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Creator\ProductConfigurationCreatorInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationConfiguratorKeyExpander;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationConfiguratorKeyExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationDefaultDisplayDataExpander;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationDefaultDisplayDataExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationStoredValueExpander;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Expander\ProductConfigurationStoredValueExpanderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Extractor\ProductConfigurationExtractor;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Extractor\ProductConfigurationExtractorInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper\ProductConfigurationGrouper;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper\ProductConfigurationGrouperInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader\ProductConfigurationReader;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader\ProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader\ProductConfigurationTemplateReader;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Reader\ProductConfigurationTemplateReaderInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver\ProductConfigurationStrategyPluginResolver;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver\ProductConfigurationStrategyPluginResolverInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Updater\ProductConfigurationUpdater;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Updater\ProductConfigurationUpdaterInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\ProductConfigurationValidator;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\ProductConfigurationValidatorInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationProductExistenceValidatorRule;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationProductUniquenessValidatorRule;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationStrategyPluginValidatorRule;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationValidatorRuleInterface;
use Spryker\Zed\ProductConfiguration\ProductConfigurationDependencyProvider;

/**
 * @method \Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationRepositoryInterface getRepository()
 * @method \Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\ProductConfiguration\ProductConfigurationConfig getConfig()
 */
class ProductConfigurationBusinessFactory extends AbstractBusinessFactory
{
    public function createProductConfigurationReader(): ProductConfigurationReaderInterface
    {
        return new ProductConfigurationReader(
            $this->getRepository(),
        );
    }

    public function createProductConfigurationCreator(): ProductConfigurationCreatorInterface
    {
        return new ProductConfigurationCreator(
            $this->createProductConfigurationCreateValidator(),
            $this->createProductConfigurationDefaultDisplayDataExpander(),
            $this->createProductConfigurationGrouper(),
            $this->getEntityManager(),
        );
    }

    public function createProductConfigurationUpdater(): ProductConfigurationUpdaterInterface
    {
        return new ProductConfigurationUpdater(
            $this->createProductConfigurationReader(),
            $this->createProductConfigurationStoredValueExpander(),
            $this->createProductConfigurationUpdateValidator(),
            $this->createProductConfigurationDefaultDisplayDataExpander(),
            $this->createProductConfigurationGrouper(),
            $this->getEntityManager(),
        );
    }

    public function createProductConfigurationStoredValueExpander(): ProductConfigurationStoredValueExpanderInterface
    {
        return new ProductConfigurationStoredValueExpander();
    }

    public function createProductConfigurationDefaultDisplayDataExpander(): ProductConfigurationDefaultDisplayDataExpanderInterface
    {
        return new ProductConfigurationDefaultDisplayDataExpander(
            $this->createProductConfigurationStrategyPluginResolver(),
        );
    }

    public function createProductConfigurationGrouper(): ProductConfigurationGrouperInterface
    {
        return new ProductConfigurationGrouper();
    }

    public function createProductConfigurationValidator(): ProductConfigurationValidatorInterface
    {
        return new ProductConfigurationValidator(
            $this->createProductConfigurationGrouper(),
            $this->getProductConfigurationValidatorRules(),
        );
    }

    public function createProductConfigurationCreateValidator(): ProductConfigurationValidatorInterface
    {
        return new ProductConfigurationValidator(
            $this->createProductConfigurationGrouper(),
            $this->getProductConfigurationCreateValidatorRules(),
        );
    }

    public function createProductConfigurationUpdateValidator(): ProductConfigurationValidatorInterface
    {
        return new ProductConfigurationValidator(
            $this->createProductConfigurationGrouper(),
            $this->getProductConfigurationUpdateValidatorRules(),
        );
    }

    /**
     * @return list<\Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationValidatorRuleInterface>
     */
    public function getProductConfigurationValidatorRules(): array
    {
        return [
            $this->createProductConfigurationStrategyPluginValidatorRule(),
        ];
    }

    /**
     * @return list<\Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationValidatorRuleInterface>
     */
    public function getProductConfigurationCreateValidatorRules(): array
    {
        return [
            $this->createProductConfigurationProductExistenceValidatorRule(),
            $this->createProductConfigurationProductUniquenessValidatorRule(),
            ...$this->getProductConfigurationValidatorRules(),
        ];
    }

    /**
     * @return list<\Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationValidatorRuleInterface>
     */
    public function getProductConfigurationUpdateValidatorRules(): array
    {
        return $this->getProductConfigurationValidatorRules();
    }

    public function createProductConfigurationStrategyPluginValidatorRule(): ProductConfigurationValidatorRuleInterface
    {
        return new ProductConfigurationStrategyPluginValidatorRule(
            $this->createProductConfigurationStrategyPluginResolver(),
        );
    }

    public function createProductConfigurationProductExistenceValidatorRule(): ProductConfigurationValidatorRuleInterface
    {
        return new ProductConfigurationProductExistenceValidatorRule(
            $this->createProductConfigurationExtractor(),
            $this->getProductFacade(),
        );
    }

    public function createProductConfigurationProductUniquenessValidatorRule(): ProductConfigurationValidatorRuleInterface
    {
        return new ProductConfigurationProductUniquenessValidatorRule(
            $this->createProductConfigurationExtractor(),
            $this->getRepository(),
        );
    }

    public function createProductConfigurationExtractor(): ProductConfigurationExtractorInterface
    {
        return new ProductConfigurationExtractor();
    }

    public function createProductConfigurationTemplateReader(): ProductConfigurationTemplateReaderInterface
    {
        return new ProductConfigurationTemplateReader(
            $this->getProductConfigurationTemplatePlugins(),
        );
    }

    public function createProductConfigurationConfiguratorKeyExpander(): ProductConfigurationConfiguratorKeyExpanderInterface
    {
        return new ProductConfigurationConfiguratorKeyExpander(
            $this->getProductConfigurationConfiguratorKeyResolverPlugins(),
        );
    }

    public function createProductConfigurationStrategyPluginResolver(): ProductConfigurationStrategyPluginResolverInterface
    {
        return new ProductConfigurationStrategyPluginResolver(
            $this->getProductConfigurationValidatorStrategyPlugins(),
            $this->getProductConfigurationDefaultDisplayDataStrategyPlugins(),
        );
    }

    public function getProductFacade(): ProductFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationDependencyProvider::FACADE_PRODUCT);
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface>
     */
    public function getProductConfigurationValidatorStrategyPlugins(): array
    {
        return $this->getProvidedDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY);
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface>
     */
    public function getProductConfigurationDefaultDisplayDataStrategyPlugins(): array
    {
        return $this->getProvidedDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_DEFAULT_DISPLAY_DATA_STRATEGY);
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface>
     */
    public function getProductConfigurationTemplatePlugins(): array
    {
        return $this->getProvidedDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE);
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface>
     */
    public function getProductConfigurationConfiguratorKeyResolverPlugins(): array
    {
        return $this->getProvidedDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER);
    }
}
