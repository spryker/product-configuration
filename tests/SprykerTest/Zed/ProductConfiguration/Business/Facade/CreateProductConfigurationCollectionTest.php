<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfiguration\Business\Facade;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;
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
 * @group CreateProductConfigurationCollectionTest
 * Add your own group annotations below this line
 */
class CreateProductConfigurationCollectionTest extends Unit
{
    protected const string GIVEN_DEFAULT_DISPLAY_DATA = '{"given": "display data"}';

    protected const string ERROR_MESSAGE_PRODUCT_NOT_FOUND = 'product_configuration.validation.product_not_found';

    protected const string ERROR_MESSAGE_PRODUCT_CONFIGURATION_NOT_UNIQUE = 'product_configuration.validation.product_configuration_not_unique';

    protected const int ID_PRODUCT_CONCRETE_NOT_EXISTING = 0;

    protected ProductConfigurationBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY,
            [$this->tester->createValidatorStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION, ProductConfigurationBusinessTester::ERROR_MESSAGE)],
        );
        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_DEFAULT_DISPLAY_DATA_STRATEGY,
            [$this->tester->createDefaultDisplayDataStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::GENERATED_DEFAULT_DISPLAY_DATA)],
        );
    }

    public function testCreatesProductConfigurationWithTheDefaultDisplayDataOfTheApplicablePlugin(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        // Assert
        $this->assertCount(0, $productConfigurationCollectionResponseTransfer->getErrors());
        $createdProductConfigurationTransfer = $productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(0);
        $this->assertNotNull($createdProductConfigurationTransfer->getIdProductConfiguration());

        $persistedProductConfigurationTransfer = $this->findPersistedProductConfiguration($productConfigurationTransfer->getSkuOrFail());
        $this->assertNotNull($persistedProductConfigurationTransfer);
        $this->assertSame(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, $persistedProductConfigurationTransfer->getConfiguratorKey());
        $this->assertSame(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION, $persistedProductConfigurationTransfer->getDefaultConfiguration());
        $this->assertSame(ProductConfigurationBusinessTester::GENERATED_DEFAULT_DISPLAY_DATA, $persistedProductConfigurationTransfer->getDefaultDisplayData());
        $this->assertFalse($persistedProductConfigurationTransfer->getIsComplete());
    }

    public function testKeepsTheGivenDefaultDisplayDataWhenNoDisplayDataPluginIsApplicable(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)
            ->setDefaultDisplayData(static::GIVEN_DEFAULT_DISPLAY_DATA);

        // Act
        $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        // Assert
        $persistedProductConfigurationTransfer = $this->findPersistedProductConfiguration($productConfigurationTransfer->getSkuOrFail());
        $this->assertNotNull($persistedProductConfigurationTransfer);
        $this->assertSame(static::GIVEN_DEFAULT_DISPLAY_DATA, $persistedProductConfigurationTransfer->getDefaultDisplayData());
    }

    public function testCreatesNothingWhenTransactionalAndOneItemIsInvalid(): void
    {
        // Arrange
        $validProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);
        $invalidProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($validProductConfigurationTransfer)
                ->addProductConfiguration($invalidProductConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame('1', $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getEntityIdentifier());
        $this->assertNull($this->findPersistedProductConfiguration($validProductConfigurationTransfer->getSkuOrFail()));
        $this->assertNull($this->findPersistedProductConfiguration($invalidProductConfigurationTransfer->getSkuOrFail()));
    }

    public function testIsTransactionalWhenTheTransactionalFlagIsNotSet(): void
    {
        // Arrange
        $validProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);
        $invalidProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->addProductConfiguration($validProductConfigurationTransfer)
                ->addProductConfiguration($invalidProductConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertNull($this->findPersistedProductConfiguration($validProductConfigurationTransfer->getSkuOrFail()));
    }

    public function testCreatesTheValidItemsWhenNotTransactional(): void
    {
        // Arrange
        $validProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);
        $invalidProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(false)
                ->addProductConfiguration($validProductConfigurationTransfer)
                ->addProductConfiguration($invalidProductConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame('1', $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getEntityIdentifier());
        $this->assertCount(2, $productConfigurationCollectionResponseTransfer->getProductConfigurations());
        $this->assertNotNull($this->findPersistedProductConfiguration($validProductConfigurationTransfer->getSkuOrFail()));
        $this->assertNull($this->findPersistedProductConfiguration($invalidProductConfigurationTransfer->getSkuOrFail()));
    }

    public function testReturnsProductNotFoundErrorAndCreatesTheOtherItemsWhenNotTransactional(): void
    {
        // Arrange
        $unknownProductConfigurationTransfer = (new ProductConfigurationTransfer())
            ->setFkProduct(static::ID_PRODUCT_CONCRETE_NOT_EXISTING)
            ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
            ->setDefaultConfiguration(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)
            ->setIsComplete(false);
        $validProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(false)
                ->addProductConfiguration($unknownProductConfigurationTransfer)
                ->addProductConfiguration($validProductConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_PRODUCT_NOT_FOUND, $errorTransfer->getMessage());
        $this->assertSame('0', $errorTransfer->getEntityIdentifier());
        $this->assertNotNull($this->findPersistedProductConfiguration($validProductConfigurationTransfer->getSkuOrFail()));
    }

    public function testReturnsOnlyTheProductNotFoundErrorForAnUnknownProductWithAnInvalidConfiguration(): void
    {
        // Arrange
        $productConfigurationTransfer = (new ProductConfigurationTransfer())
            ->setFkProduct(static::ID_PRODUCT_CONCRETE_NOT_EXISTING)
            ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
            ->setDefaultConfiguration(ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(static::ERROR_MESSAGE_PRODUCT_NOT_FOUND, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
    }

    public function testReturnsNotUniqueErrorForAProductThatAlreadyHasAProductConfiguration(): void
    {
        // Arrange
        $persistedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration(
                    (new ProductConfigurationTransfer())
                        ->setFkProduct($persistedProductConfigurationTransfer->getFkProductOrFail())
                        ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
                        ->setDefaultConfiguration(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION),
                ),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(static::ERROR_MESSAGE_PRODUCT_CONFIGURATION_NOT_UNIQUE, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
    }

    public function testReturnsNotUniqueErrorForTheSecondProductConfigurationOfAProductInTheRequest(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($productConfigurationTransfer)
                ->addProductConfiguration(clone $productConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_PRODUCT_CONFIGURATION_NOT_UNIQUE, $errorTransfer->getMessage());
        $this->assertSame('1', $errorTransfer->getEntityIdentifier());
        $this->assertNull($this->findPersistedProductConfiguration($productConfigurationTransfer->getSkuOrFail()));
    }

    public function testReturnsTheProductConfigurationsInTheOrderOfTheRequest(): void
    {
        // Arrange
        $invalidProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION);
        $validProductConfigurationTransfer = $this->createProductConfigurationTransfer(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->createProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(false)
                ->addProductConfiguration($invalidProductConfigurationTransfer)
                ->addProductConfiguration($validProductConfigurationTransfer),
        );

        // Assert
        $this->assertSame([0, 1], array_keys($productConfigurationCollectionResponseTransfer->getProductConfigurations()->getArrayCopy()));
        $this->assertNull($productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(0)->getIdProductConfiguration());
        $this->assertNotNull($productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(1)->getIdProductConfiguration());
    }

    protected function createProductConfigurationTransfer(string $configuratorKey, string $defaultConfiguration): ProductConfigurationTransfer
    {
        $productConcreteTransfer = $this->tester->haveProduct();
        $this->tester->addProductConfigurationCleanupForProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail());

        return (new ProductConfigurationTransfer())
            ->setFkProduct($productConcreteTransfer->getIdProductConcreteOrFail())
            ->setSku($productConcreteTransfer->getSkuOrFail())
            ->setConfiguratorKey($configuratorKey)
            ->setDefaultConfiguration($defaultConfiguration)
            ->setIsComplete(false);
    }

    protected function findPersistedProductConfiguration(string $sku): ?ProductConfigurationTransfer
    {
        $productConfigurationCollectionTransfer = $this->tester->getFacade()->getProductConfigurationCollection(
            (new ProductConfigurationCriteriaTransfer())->setProductConfigurationConditions(
                (new ProductConfigurationConditionsTransfer())->addSku($sku),
            ),
        );

        if ($productConfigurationCollectionTransfer->getProductConfigurations()->count() === 0) {
            return null;
        }

        return $productConfigurationCollectionTransfer->getProductConfigurations()->offsetGet(0);
    }
}
