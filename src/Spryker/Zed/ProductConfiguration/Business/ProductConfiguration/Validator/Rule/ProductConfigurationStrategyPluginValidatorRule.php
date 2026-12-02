<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule;

use ArrayObject;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Resolver\ProductConfigurationStrategyPluginResolverInterface;

class ProductConfigurationStrategyPluginValidatorRule implements ProductConfigurationValidatorRuleInterface
{
    protected const string GLOSSARY_KEY_CONFIGURATOR_KEY_NOT_SUPPORTED = 'product_configuration.validation.configurator_key_not_supported';

    protected const string GLOSSARY_PARAMETER_CONFIGURATOR_KEY = '%configurator_key%';

    public function __construct(
        protected ProductConfigurationStrategyPluginResolverInterface $productConfigurationStrategyPluginResolver
    ) {
    }

    public function validate(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ErrorCollectionTransfer {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $isValidatorRequired = (bool)$productConfigurationCollectionRequestTransfer->getIsValidatorRequired();

        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $entityIdentifier => $productConfigurationTransfer) {
            $errorTransfers = $this->validateProductConfiguration($productConfigurationTransfer, $isValidatorRequired);

            foreach ($errorTransfers as $errorTransfer) {
                $errorCollectionTransfer->addError($errorTransfer->setEntityIdentifier((string)$entityIdentifier));
            }
        }

        return $errorCollectionTransfer;
    }

    /**
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\ErrorTransfer>
     */
    protected function validateProductConfiguration(
        ProductConfigurationTransfer $productConfigurationTransfer,
        bool $isValidatorRequired
    ): ArrayObject {
        $productConfigurationValidatorStrategyPlugin = $this->productConfigurationStrategyPluginResolver
            ->findValidatorStrategyPlugin($productConfigurationTransfer);

        if ($productConfigurationValidatorStrategyPlugin !== null) {
            return $productConfigurationValidatorStrategyPlugin->validate($productConfigurationTransfer)->getErrors();
        }

        if (!$isValidatorRequired) {
            return new ArrayObject();
        }

        return new ArrayObject([$this->createConfiguratorKeyNotSupportedErrorTransfer($productConfigurationTransfer)]);
    }

    protected function createConfiguratorKeyNotSupportedErrorTransfer(ProductConfigurationTransfer $productConfigurationTransfer): ErrorTransfer
    {
        return (new ErrorTransfer())
            ->setMessage(static::GLOSSARY_KEY_CONFIGURATOR_KEY_NOT_SUPPORTED)
            ->setParameters([
                static::GLOSSARY_PARAMETER_CONFIGURATOR_KEY => (string)$productConfigurationTransfer->getConfiguratorKey(),
            ]);
    }
}
