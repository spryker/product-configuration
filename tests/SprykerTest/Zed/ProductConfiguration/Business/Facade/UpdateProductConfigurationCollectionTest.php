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
use Orm\Zed\ProductConfiguration\Persistence\SpyProductConfigurationQuery;
use Spryker\Zed\ProductConfiguration\ProductConfigurationDependencyProvider;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
use SprykerTest\Zed\ProductConfiguration\ProductConfigurationBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfiguration
 * @group Business
 * @group Facade
 * @group UpdateProductConfigurationCollectionTest
 * Add your own group annotations below this line
 */
class UpdateProductConfigurationCollectionTest extends Unit
{
    protected const string DELETED_CONFIGURATOR_KEY = 'DELETED_CONFIGURATOR';

    protected const string ERROR_MESSAGE_NOT_FOUND = 'product_configuration.validation.product_configuration_not_found';

    protected const string OTHER_VALID_DEFAULT_CONFIGURATION = 'valid other';

    protected const string PAST_UPDATED_AT = '2020-01-01 00:00:00';

    protected const int ID_PRODUCT_CONFIGURATION_NOT_EXISTING = 0;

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
            [
                $this->tester->createDefaultDisplayDataStrategyPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, ProductConfigurationBusinessTester::GENERATED_DEFAULT_DISPLAY_DATA),
                $this->createDeletingDefaultDisplayDataStrategyPlugin(static::DELETED_CONFIGURATOR_KEY),
            ],
        );
    }

    public function testReplacesTheContentOfTheProductConfiguration(): void
    {
        // Arrange
        $persistedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted([
            ProductConfigurationTransfer::IS_COMPLETE => true,
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($this->createUpdateTransfer($persistedProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $this->assertCount(0, $productConfigurationCollectionResponseTransfer->getErrors());

        $updatedProductConfigurationTransfer = $this->getPersistedProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail());
        $this->assertSame(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, $updatedProductConfigurationTransfer->getConfiguratorKey());
        $this->assertSame(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION, $updatedProductConfigurationTransfer->getDefaultConfiguration());
        $this->assertSame(ProductConfigurationBusinessTester::GENERATED_DEFAULT_DISPLAY_DATA, $updatedProductConfigurationTransfer->getDefaultDisplayData());
        $this->assertFalse($updatedProductConfigurationTransfer->getIsComplete());
        $this->assertSame($persistedProductConfigurationTransfer->getFkProduct(), $updatedProductConfigurationTransfer->getFkProduct());
    }

    public function testReplacesTheContentOfEachProductConfigurationOfTheCollection(): void
    {
        // Arrange
        $firstProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $secondProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($this->createUpdateTransfer($firstProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION))
                ->addProductConfiguration($this->createUpdateTransfer($secondProductConfigurationTransfer, static::OTHER_VALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $this->assertCount(0, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(
            $secondProductConfigurationTransfer->getIdProductConfigurationOrFail(),
            $productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(1)->getIdProductConfiguration(),
        );
        $this->assertSame(
            ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION,
            $this->getPersistedProductConfiguration($firstProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
        $this->assertSame(
            static::OTHER_VALID_DEFAULT_CONFIGURATION,
            $this->getPersistedProductConfiguration($secondProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    public function testUpdatesTheTimeOfTheLastChange(): void
    {
        // Arrange
        $persistedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        SpyProductConfigurationQuery::create()
            ->filterByIdProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail())
            ->update(['UpdatedAt' => static::PAST_UPDATED_AT]);

        // Act
        $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($this->createUpdateTransfer($persistedProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $updatedProductConfigurationTransfer = $this->getPersistedProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail());
        $this->assertStringStartsNotWith('2020-01-01', (string)$updatedProductConfigurationTransfer->getUpdatedAt());
    }

    public function testReturnsNotFoundErrorForAnUnknownProductConfiguration(): void
    {
        // Arrange
        $productConfigurationTransfer = (new ProductConfigurationTransfer())
            ->setIdProductConfiguration(static::ID_PRODUCT_CONFIGURATION_NOT_EXISTING)
            ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
            ->setDefaultConfiguration(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)
            ->setIsComplete(false);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_NOT_FOUND, $errorTransfer->getMessage());
        $this->assertSame('0', $errorTransfer->getEntityIdentifier());
    }

    public function testReturnsOnlyTheNotFoundErrorForAnUnknownProductConfigurationWhenTheValidatorIsRequired(): void
    {
        // Arrange
        $productConfigurationTransfer = (new ProductConfigurationTransfer())
            ->setIdProductConfiguration(static::ID_PRODUCT_CONFIGURATION_NOT_EXISTING)
            ->setDefaultConfiguration(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->setIsValidatorRequired(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(static::ERROR_MESSAGE_NOT_FOUND, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
    }

    public function testReturnsTheProductConfigurationsInTheOrderOfTheRequest(): void
    {
        // Arrange
        $invalidProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $validProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(false)
                ->addProductConfiguration($this->createUpdateTransfer($invalidProductConfigurationTransfer, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION))
                ->addProductConfiguration($this->createUpdateTransfer($validProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $this->assertSame([0, 1], array_keys($productConfigurationCollectionResponseTransfer->getProductConfigurations()->getArrayCopy()));
        $this->assertSame(
            $validProductConfigurationTransfer->getIdProductConfigurationOrFail(),
            $productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(1)->getIdProductConfiguration(),
        );
    }

    public function testUpdatesNothingWhenTransactionalAndOneItemIsInvalid(): void
    {
        // Arrange
        $firstProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $secondProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration($this->createUpdateTransfer($firstProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION))
                ->addProductConfiguration($this->createUpdateTransfer($secondProductConfigurationTransfer, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame('1', $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getEntityIdentifier());
        $this->assertSame(
            $firstProductConfigurationTransfer->getDefaultConfiguration(),
            $this->getPersistedProductConfiguration($firstProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    public function testUpdatesTheValidItemsWhenNotTransactional(): void
    {
        // Arrange
        $validProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $invalidProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(false)
                ->addProductConfiguration($this->createUpdateTransfer($validProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION))
                ->addProductConfiguration($this->createUpdateTransfer($invalidProductConfigurationTransfer, ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION)),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame('1', $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getEntityIdentifier());
        $this->assertSame(
            ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION,
            $this->getPersistedProductConfiguration($validProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
        $this->assertSame(
            $invalidProductConfigurationTransfer->getDefaultConfiguration(),
            $this->getPersistedProductConfiguration($invalidProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    public function testValidatesAnUpdateWithoutConfiguratorKeyWithTheStoredConfiguratorKey(): void
    {
        // Arrange
        $persistedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted([
            ProductConfigurationTransfer::CONFIGURATOR_KEY => ProductConfigurationBusinessTester::CONFIGURATOR_KEY,
            ProductConfigurationTransfer::DEFAULT_CONFIGURATION => ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION,
        ]);

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration(
                    (new ProductConfigurationTransfer())
                        ->setIdProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail())
                        ->setDefaultConfiguration(ProductConfigurationBusinessTester::INVALID_DEFAULT_CONFIGURATION),
                ),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame(ProductConfigurationBusinessTester::ERROR_MESSAGE, $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getMessage());
        $this->assertSame(
            ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION,
            $this->getPersistedProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    public function testGeneratesTheDefaultDisplayDataOfAnUpdateWithoutConfiguratorKeyWithTheStoredConfiguratorKey(): void
    {
        // Arrange
        $persistedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted([
            ProductConfigurationTransfer::CONFIGURATOR_KEY => ProductConfigurationBusinessTester::CONFIGURATOR_KEY,
        ]);

        // Act
        $this->tester->getFacade()->updateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsTransactional(true)
                ->addProductConfiguration(
                    (new ProductConfigurationTransfer())
                        ->setIdProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail())
                        ->setDefaultConfiguration(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION),
                ),
        );

        // Assert
        $updatedProductConfigurationTransfer = $this->getPersistedProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail());
        $this->assertSame(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, $updatedProductConfigurationTransfer->getConfiguratorKey());
        $this->assertSame(ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION, $updatedProductConfigurationTransfer->getDefaultConfiguration());
        $this->assertSame(ProductConfigurationBusinessTester::GENERATED_DEFAULT_DISPLAY_DATA, $updatedProductConfigurationTransfer->getDefaultDisplayData());
    }

    /**
     * @disableTransaction
     */
    public function testRollsBackTheUpdateWhenTransactionalAndAProductConfigurationIsDeletedAfterTheValidation(): void
    {
        // Arrange
        $otherProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $deletedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            $this->createRequestDeletingTheSecondProductConfiguration($otherProductConfigurationTransfer, $deletedProductConfigurationTransfer)
                ->setIsTransactional(true),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $errorTransfer = $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0);
        $this->assertSame(static::ERROR_MESSAGE_NOT_FOUND, $errorTransfer->getMessage());
        $this->assertSame('1', $errorTransfer->getEntityIdentifier());
        $this->assertSame(
            $otherProductConfigurationTransfer->getDefaultConfiguration(),
            $this->getPersistedProductConfiguration($otherProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    public function testUpdatesTheOtherItemsWhenNotTransactionalAndAProductConfigurationIsDeletedAfterTheValidation(): void
    {
        // Arrange
        $otherProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();
        $deletedProductConfigurationTransfer = $this->tester->haveProductConfigurationTransferPersisted();

        // Act
        $productConfigurationCollectionResponseTransfer = $this->tester->getFacade()->updateProductConfigurationCollection(
            $this->createRequestDeletingTheSecondProductConfiguration($otherProductConfigurationTransfer, $deletedProductConfigurationTransfer)
                ->setIsTransactional(false),
        );

        // Assert
        $this->assertCount(1, $productConfigurationCollectionResponseTransfer->getErrors());
        $this->assertSame('1', $productConfigurationCollectionResponseTransfer->getErrors()->offsetGet(0)->getEntityIdentifier());
        $this->assertSame(
            ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION,
            $this->getPersistedProductConfiguration($otherProductConfigurationTransfer->getIdProductConfigurationOrFail())->getDefaultConfiguration(),
        );
    }

    protected function createRequestDeletingTheSecondProductConfiguration(
        ProductConfigurationTransfer $otherProductConfigurationTransfer,
        ProductConfigurationTransfer $deletedProductConfigurationTransfer
    ): ProductConfigurationCollectionRequestTransfer {
        return (new ProductConfigurationCollectionRequestTransfer())
            ->addProductConfiguration($this->createUpdateTransfer($otherProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION))
            ->addProductConfiguration(
                $this->createUpdateTransfer($deletedProductConfigurationTransfer, ProductConfigurationBusinessTester::VALID_DEFAULT_CONFIGURATION)
                    ->setConfiguratorKey(static::DELETED_CONFIGURATOR_KEY),
            );
    }

    protected function createDeletingDefaultDisplayDataStrategyPlugin(string $configuratorKey): ProductConfigurationDefaultDisplayDataStrategyPluginInterface
    {
        return new class ($configuratorKey) implements ProductConfigurationDefaultDisplayDataStrategyPluginInterface {
            public function __construct(protected string $configuratorKey)
            {
            }

            public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
            {
                return $productConfigurationTransfer->getConfiguratorKey() === $this->configuratorKey;
            }

            public function getDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string
            {
                SpyProductConfigurationQuery::create()
                    ->filterByIdProductConfiguration($productConfigurationTransfer->getIdProductConfigurationOrFail())
                    ->delete();

                return '';
            }
        };
    }

    protected function createUpdateTransfer(
        ProductConfigurationTransfer $persistedProductConfigurationTransfer,
        string $defaultConfiguration
    ): ProductConfigurationTransfer {
        return (new ProductConfigurationTransfer())
            ->setIdProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail())
            ->setConfiguratorKey(ProductConfigurationBusinessTester::CONFIGURATOR_KEY)
            ->setDefaultConfiguration($defaultConfiguration)
            ->setIsComplete(false);
    }

    protected function getPersistedProductConfiguration(int $idProductConfiguration): ProductConfigurationTransfer
    {
        return $this->tester->getFacade()
            ->getProductConfigurationCollection(
                (new ProductConfigurationCriteriaTransfer())->setProductConfigurationConditions(
                    (new ProductConfigurationConditionsTransfer())->addIdProductConfiguration($idProductConfiguration),
                ),
            )
            ->getProductConfigurations()
            ->offsetGet(0);
    }
}
