<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfiguration\Business\Facade;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationTemplateConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCriteriaTransfer;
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
 * @group GetProductConfigurationTemplateCollectionTest
 * Add your own group annotations below this line
 */
class GetProductConfigurationTemplateCollectionTest extends Unit
{
    protected const string UNKNOWN_CONFIGURATOR_KEY = 'UNKNOWN_CONFIGURATOR';

    protected const string TEMPLATE_FILE_PATH = '/templates/test-configurator.json';

    protected const string OTHER_TEMPLATE_FILE_PATH = '/templates/other-configurator.yml';

    protected ProductConfigurationBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE,
            [
                $this->tester->createTemplatePlugin(ProductConfigurationBusinessTester::CONFIGURATOR_KEY, static::TEMPLATE_FILE_PATH),
                $this->tester->createTemplatePlugin(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY, static::OTHER_TEMPLATE_FILE_PATH),
            ],
        );
    }

    public function testReturnsTheTemplateFileOfEveryPluginInThePluginOrder(): void
    {
        // Act
        $productConfigurationTemplateCollectionTransfer = $this->tester->getFacade()
            ->getProductConfigurationTemplateCollection(new ProductConfigurationTemplateCriteriaTransfer());

        // Assert
        $this->assertSame(
            [
                ProductConfigurationBusinessTester::CONFIGURATOR_KEY => static::TEMPLATE_FILE_PATH,
                ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY => static::OTHER_TEMPLATE_FILE_PATH,
            ],
            $this->getFilePathsIndexedByConfiguratorKey($productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles()->getArrayCopy()),
        );
    }

    public function testReturnsOnlyTheTemplatesOfTheRequestedConfigurators(): void
    {
        // Arrange
        $productConfigurationTemplateCriteriaTransfer = (new ProductConfigurationTemplateCriteriaTransfer())
            ->setProductConfigurationTemplateConditions(
                (new ProductConfigurationTemplateConditionsTransfer())->addConfiguratorKey(ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY),
            );

        // Act
        $productConfigurationTemplateCollectionTransfer = $this->tester->getFacade()
            ->getProductConfigurationTemplateCollection($productConfigurationTemplateCriteriaTransfer);

        // Assert
        $this->assertSame(
            [ProductConfigurationBusinessTester::OTHER_CONFIGURATOR_KEY => static::OTHER_TEMPLATE_FILE_PATH],
            $this->getFilePathsIndexedByConfiguratorKey($productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles()->getArrayCopy()),
        );
    }

    public function testReturnsAnEmptyCollectionWhenNoPluginBelongsToTheRequestedConfigurators(): void
    {
        // Arrange
        $productConfigurationTemplateCriteriaTransfer = (new ProductConfigurationTemplateCriteriaTransfer())
            ->setProductConfigurationTemplateConditions(
                (new ProductConfigurationTemplateConditionsTransfer())->addConfiguratorKey(static::UNKNOWN_CONFIGURATOR_KEY),
            );

        // Act
        $productConfigurationTemplateCollectionTransfer = $this->tester->getFacade()
            ->getProductConfigurationTemplateCollection($productConfigurationTemplateCriteriaTransfer);

        // Assert
        $this->assertCount(0, $productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles());
    }

    /**
     * @param list<\Generated\Shared\Transfer\ProductConfigurationTemplateFileTransfer> $productConfigurationTemplateFileTransfers
     *
     * @return array<string, string>
     */
    protected function getFilePathsIndexedByConfiguratorKey(array $productConfigurationTemplateFileTransfers): array
    {
        $filePaths = [];

        foreach ($productConfigurationTemplateFileTransfers as $productConfigurationTemplateFileTransfer) {
            $filePaths[$productConfigurationTemplateFileTransfer->getConfiguratorKeyOrFail()] = $productConfigurationTemplateFileTransfer->getFilePathOrFail();
        }

        return $filePaths;
    }
}
