<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfiguration;

use Codeception\Actor;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = NULL)
 * @method \Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface getFacade()
 *
 * @SuppressWarnings(PHPMD)
 */
class ProductConfigurationBusinessTester extends Actor
{
    use _generated\ProductConfigurationBusinessTesterActions;

    public const string ERROR_PATH = 'groups[0].default';

    public const string CONFIGURATOR_KEY = 'TEST_CONFIGURATOR';

    public const string OTHER_CONFIGURATOR_KEY = 'OTHER_CONFIGURATOR';

    public const string VALID_DEFAULT_CONFIGURATION = 'valid';

    public const string INVALID_DEFAULT_CONFIGURATION = 'invalid';

    public const string ERROR_MESSAGE = 'test.validation.error';

    public const string GENERATED_DEFAULT_DISPLAY_DATA = '{"Flow Rate": "5 m³/h"}';

    public function createValidatorStrategyPlugin(
        string $configuratorKey,
        string $invalidDefaultConfiguration,
        string $errorMessage
    ): ProductConfigurationValidatorStrategyPluginInterface {
        return new class ($configuratorKey, $invalidDefaultConfiguration, $errorMessage) implements ProductConfigurationValidatorStrategyPluginInterface {
            public function __construct(
                protected string $configuratorKey,
                protected string $invalidDefaultConfiguration,
                protected string $errorMessage
            ) {
            }

            public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
            {
                return $productConfigurationTransfer->getConfiguratorKey() === $this->configuratorKey;
            }

            public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
            {
                $errorCollectionTransfer = new ErrorCollectionTransfer();

                if ($productConfigurationTransfer->getDefaultConfiguration() !== $this->invalidDefaultConfiguration) {
                    return $errorCollectionTransfer;
                }

                return $errorCollectionTransfer->addError(
                    (new ErrorTransfer())
                        ->setMessage($this->errorMessage)
                        ->setParameters(['%path%' => ProductConfigurationBusinessTester::ERROR_PATH]),
                );
            }
        };
    }

    public function createDefaultDisplayDataStrategyPlugin(
        string $configuratorKey,
        string $defaultDisplayData
    ): ProductConfigurationDefaultDisplayDataStrategyPluginInterface {
        return new class ($configuratorKey, $defaultDisplayData) implements ProductConfigurationDefaultDisplayDataStrategyPluginInterface {
            public function __construct(protected string $configuratorKey, protected string $defaultDisplayData)
            {
            }

            public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
            {
                return $productConfigurationTransfer->getConfiguratorKey() === $this->configuratorKey;
            }

            public function getDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string
            {
                return $this->defaultDisplayData;
            }
        };
    }

    public function createTemplatePlugin(string $configuratorKey, string $templateFilePath): ProductConfigurationTemplatePluginInterface
    {
        return new class ($configuratorKey, $templateFilePath) implements ProductConfigurationTemplatePluginInterface {
            public function __construct(protected string $configuratorKey, protected string $templateFilePath)
            {
            }

            public function getConfiguratorKey(): string
            {
                return $this->configuratorKey;
            }

            public function getTemplateFilePath(): string
            {
                return $this->templateFilePath;
            }
        };
    }

    public function createConfiguratorKeyResolverPlugin(
        string $configuratorKey,
        string $recognizedDefaultConfiguration
    ): ProductConfigurationConfiguratorKeyResolverPluginInterface {
        return new class ($configuratorKey, $recognizedDefaultConfiguration) implements ProductConfigurationConfiguratorKeyResolverPluginInterface {
            public function __construct(protected string $configuratorKey, protected string $recognizedDefaultConfiguration)
            {
            }

            public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string
            {
                if ($productConfigurationTransfer->getDefaultConfiguration() !== $this->recognizedDefaultConfiguration) {
                    return null;
                }

                return $this->configuratorKey;
            }
        };
    }
}
