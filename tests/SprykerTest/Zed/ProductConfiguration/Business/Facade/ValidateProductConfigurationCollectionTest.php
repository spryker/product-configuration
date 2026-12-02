<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfiguration\Business\Facade;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfiguration\ProductConfigurationDependencyProvider;
use SprykerTest\Zed\ProductConfiguration\ProductConfigurationBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfiguration
 * @group Business
 * @group Facade
 * @group ValidateProductConfigurationCollectionTest
 * Add your own group annotations below this line
 */
class ValidateProductConfigurationCollectionTest extends Unit
{
    protected const string ERROR_MESSAGE_FIRST_PLUGIN = 'first.plugin.error';

    protected const string ERROR_MESSAGE_SECOND_PLUGIN = 'second.plugin.error';

    protected const string ERROR_MESSAGE_CONFIGURATOR_KEY_NOT_SUPPORTED = 'product_configuration.validation.configurator_key_not_supported';

    protected ProductConfigurationBusinessTester $tester;

    public function testReturnsNoErrorsWhenTheApplicablePluginFindsNoViolation(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_FIRST_PLUGIN),
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION]),
        );

        // Assert
        $this->assertCount(0, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getProductConfigurations());
    }

    public function testReturnsPluginErrorsWithEntityIdentifierOfTheInvalidItem(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_FIRST_PLUGIN),
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION]),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_FIRST_PLUGIN, $errorTransfer->getMessage());
        $this->assertSame('1', $errorTransfer->getEntityIdentifier());
        $this->assertSame(['%path%' => ProductConfigurationBusinessTester::ERROR_PATH], $errorTransfer->getParameters());
        $this->assertCount(2, $productConfigurationCollectionResponseTransfer->getProductConfigurations());
    }

    public function testUsesOnlyTheFirstApplicablePlugin(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_FIRST_PLUGIN),
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_SECOND_PLUGIN),
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION]),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(static::ERROR_MESSAGE_FIRST_PLUGIN, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
    }

    public function testSkipsPluginsThatAreNotApplicable(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_FIRST_PLUGIN),
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_SECOND_PLUGIN),
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION]),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(static::ERROR_MESSAGE_SECOND_PLUGIN, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
    }

    public function testReturnsNoErrorsWhenNoPluginIsApplicableAndTheValidatorIsNotRequired(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([
            $this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, static::ERROR_MESSAGE_FIRST_PLUGIN),
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION])->setIsValidatorRequired(false),
        );

        // Assert
        $this->assertCount(0, $productConfigurationCollectionResponseTransfer->getErrors());
    }

    public function testReturnsConfiguratorKeyNotSupportedErrorWhenNoPluginIsApplicableAndTheValidatorIsRequired(): void
    {
        // Arrange
        $this->setValidatorStrategyPlugins([]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->validateProductConfigurationCollection(
            $this->createRequest([ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION])->setIsValidatorRequired(true),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_CONFIGURATOR_KEY_NOT_SUPPORTED, $errorTransfer->getMessage());
        $this->assertSame('0', $errorTransfer->getEntityIdentifier());
        $this->assertSame(['%configurator_key%' => ProductConfigurationBusinessTester::CONFIGURATOR_KEY], $errorTransfer->getParameters());
    }

    /**
     * @param list<\Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface> $productConfigurationValidatorStrategyPlugins
     */
    protected function setValidatorStrategyPlugins(array $productConfigurationValidatorStrategyPlugins): void
    {
        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY,
            $productConfigurationValidatorStrategyPlugins,
        );
    }

    /**
     * @param list<string> $defaultConfigurations
     */
    protected function createRequest(array $defaultConfigurations): ProductConfigurationCollectionRequestTransfer
    {
        $productConfigurationCollectionRequestTransfer = new ProductConfigurationCollectionRequestTransfer();

        foreach ($defaultConfigurations as $defaultConfiguration) {
            $productConfigurationCollectionRequestTransfer->addProductConfiguration(
                (new ProductConfigurationTransfer())
                    ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
                    ->setDefaultConfiguration($defaultConfiguration),
            );
        }

        return $productConfigurationCollectionRequestTransfer;
    }
}
