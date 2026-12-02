<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Extractor\ProductConfigurationExtractorInterface;
use Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationRepositoryInterface;

class ProductConfigurationProductUniquenessValidatorRule implements ProductConfigurationValidatorRuleInterface
{
    protected const string GLOSSARY_KEY_PRODUCT_CONFIGURATION_NOT_UNIQUE = 'product_configuration.validation.product_configuration_not_unique';

    public function __construct(
        protected ProductConfigurationExtractorInterface $productConfigurationExtractor,
        protected ProductConfigurationRepositoryInterface $productConfigurationRepository
    ) {
    }

    public function validate(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ErrorCollectionTransfer {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $productConcreteIds = $this->productConfigurationExtractor
            ->extractProductConcreteIds($productConfigurationCollectionRequestTransfer->getProductConfigurations());
        $configuredProductConcreteIds = array_fill_keys(
            $this->productConfigurationRepository->getProductConcreteIdsWithProductConfiguration($productConcreteIds),
            true,
        );

        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $entityIdentifier => $productConfigurationTransfer) {
            $idProductConcrete = $productConfigurationTransfer->getFkProductOrFail();

            if (!isset($configuredProductConcreteIds[$idProductConcrete])) {
                $configuredProductConcreteIds[$idProductConcrete] = true;

                continue;
            }

            $errorCollectionTransfer->addError(
                (new ErrorTransfer())
                    ->setMessage(static::GLOSSARY_KEY_PRODUCT_CONFIGURATION_NOT_UNIQUE)
                    ->setEntityIdentifier((string)$entityIdentifier),
            );
        }

        return $errorCollectionTransfer;
    }
}
