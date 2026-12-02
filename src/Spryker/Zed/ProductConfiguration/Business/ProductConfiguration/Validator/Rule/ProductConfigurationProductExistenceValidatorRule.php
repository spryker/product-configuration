<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Extractor\ProductConfigurationExtractorInterface;

class ProductConfigurationProductExistenceValidatorRule implements ProductConfigurationValidatorRuleInterface
{
    protected const string GLOSSARY_KEY_PRODUCT_NOT_FOUND = 'product_configuration.validation.product_not_found';

    public function __construct(
        protected ProductConfigurationExtractorInterface $productConfigurationExtractor,
        protected ProductFacadeInterface $productFacade
    ) {
    }

    public function validate(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ErrorCollectionTransfer {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $productConcreteIds = $this->productConfigurationExtractor
            ->extractProductConcreteIds($productConfigurationCollectionRequestTransfer->getProductConfigurations());
        $existingProductConcreteIds = array_fill_keys(
            array_values($this->productFacade->getProductConcreteSkusByConcreteIds($productConcreteIds)),
            true,
        );

        foreach ($productConfigurationCollectionRequestTransfer->getProductConfigurations() as $entityIdentifier => $productConfigurationTransfer) {
            if (isset($existingProductConcreteIds[$productConfigurationTransfer->getFkProductOrFail()])) {
                continue;
            }

            $errorCollectionTransfer->addError(
                (new ErrorTransfer())
                    ->setMessage(static::GLOSSARY_KEY_PRODUCT_NOT_FOUND)
                    ->setEntityIdentifier((string)$entityIdentifier),
            );
        }

        return $errorCollectionTransfer;
    }
}
