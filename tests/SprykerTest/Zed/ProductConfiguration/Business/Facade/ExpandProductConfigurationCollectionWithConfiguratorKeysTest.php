<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfiguration\Business\Facade;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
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
 * @group ExpandProductConfigurationCollectionWithConfiguratorKeysTest
 * Add your own group annotations below this line
 */
class ExpandProductConfigurationCollectionWithConfiguratorKeysTest extends Unit
{
    protected const string PRESET_CONFIGURATOR_KEY = 'PRESET_CONFIGURATOR';

    protected const string DEFAULT_CONFIGURATION = '{"test": true}';

    protected const string OTHER_DEFAULT_CONFIGURATION = 'other: true';

    protected const string UNKNOWN_DEFAULT_CONFIGURATION = 'unknown';

    protected ProductConfigurationBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER,
            [
                $this->tester->createConfiguratorKeyResolverPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, static::DEFAULT_CONFIGURATION),
                $this->tester->createConfiguratorKeyResolverPlugin(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, static::OTHER_DEFAULT_CONFIGURATION),
            ],
        );
    }

    public function testExpandsEachProductConfigurationWithTheKeyOfThePluginThatRecognizesItsDefaultConfiguration(): void
    {
        // Arrange
        $productConfigurationCollectionTransfer = $this->createProductConfigurationCollection([
            (new ProductConfigurationTransfer())->setDefaultConfiguration(static::OTHER_DEFAULT_CONFIGURATION),
            (new ProductConfigurationTransfer())->setDefaultConfiguration(static::DEFAULT_CONFIGURATION),
        ]);

        // Act
        $productConfigurationCollectionTransfer = $this->tester->getFacade()
            ->expandProductConfigurationCollectionWithConfiguratorKeys($productConfigurationCollectionTransfer);

        // Assert
        $this->assertSame(
            [ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, ProductConfigurationBusinessTester::CONFIGURATOR_KEY],
            $this->getConfiguratorKeys($productConfigurationCollectionTransfer),
        );
    }

    public function testUsesTheFirstPluginWhenSeveralPluginsRecognizeTheDefaultConfiguration(): void
    {
        // Arrange
        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER,
            [
                $this->tester->createConfiguratorKeyResolverPlugin(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, static::DEFAULT_CONFIGURATION),
                $this->tester->createConfiguratorKeyResolverPlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, static::DEFAULT_CONFIGURATION),
            ],
        );
        $productConfigurationCollectionTransfer = $this->createProductConfigurationCollection([
            (new ProductConfigurationTransfer())->setDefaultConfiguration(static::DEFAULT_CONFIGURATION),
        ]);

        // Act
        $productConfigurationCollectionTransfer = $this->tester->getFacade()
            ->expandProductConfigurationCollectionWithConfiguratorKeys($productConfigurationCollectionTransfer);

        // Assert
        $this->assertSame([ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY], $this->getConfiguratorKeys($productConfigurationCollectionTransfer));
    }

    public function testLeavesTheConfiguratorKeyEmptyWhenNoPluginRecognizesTheDefaultConfiguration(): void
    {
        // Arrange
        $productConfigurationCollectionTransfer = $this->createProductConfigurationCollection([
            (new ProductConfigurationTransfer())->setDefaultConfiguration(static::UNKNOWN_DEFAULT_CONFIGURATION),
        ]);

        // Act
        $productConfigurationCollectionTransfer = $this->tester->getFacade()
            ->expandProductConfigurationCollectionWithConfiguratorKeys($productConfigurationCollectionTransfer);

        // Assert
        $this->assertSame([null], $this->getConfiguratorKeys($productConfigurationCollectionTransfer));
    }

    public function testKeepsAConfiguratorKeyThatIsAlreadySet(): void
    {
        // Arrange
        $productConfigurationCollectionTransfer = $this->createProductConfigurationCollection([
            (new ProductConfigurationTransfer())
                ->setConfiguratorKey(static::PRESET_CONFIGURATOR_KEY)
                ->setDefaultConfiguration(static::DEFAULT_CONFIGURATION),
        ]);

        // Act
        $productConfigurationCollectionTransfer = $this->tester->getFacade()
            ->expandProductConfigurationCollectionWithConfiguratorKeys($productConfigurationCollectionTransfer);

        // Assert
        $this->assertSame([static::PRESET_CONFIGURATOR_KEY], $this->getConfiguratorKeys($productConfigurationCollectionTransfer));
    }

    /**
     * @param list<\Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     */
    protected function createProductConfigurationCollection(array $productConfigurationTransfers): ProductConfigurationCollectionTransfer
    {
        $productConfigurationCollectionTransfer = new ProductConfigurationCollectionTransfer();

        foreach ($productConfigurationTransfers as $productConfigurationTransfer) {
            $productConfigurationCollectionTransfer->addProductConfiguration($productConfigurationTransfer);
        }

        return $productConfigurationCollectionTransfer;
    }

    /**
     * @return list<string|null>
     */
    protected function getConfiguratorKeys(ProductConfigurationCollectionTransfer $productConfigurationCollectionTransfer): array
    {
        $configuratorKeys = [];

        foreach ($productConfigurationCollectionTransfer->getProductConfigurations() as $productConfigurationTransfer) {
            $configuratorKeys[] = $productConfigurationTransfer->getConfiguratorKey();
        }

        return $configuratorKeys;
    }
}
