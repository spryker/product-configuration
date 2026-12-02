<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator;

use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper\ProductConfigurationGrouperInterface;

class ProductConfigurationValidator implements ProductConfigurationValidatorInterface
{
    /**
     * @param list<\Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Validator\Rule\ProductConfigurationValidatorRuleInterface> $productConfigurationValidatorRules
     */
    public function __construct(
        protected ProductConfigurationGrouperInterface $productConfigurationGrouper,
        protected array $productConfigurationValidatorRules
    ) {
    }

    public function validateCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer,
        ?ProductConfigurationCollectionResponseTransfer $productConfigurationCollectionResponseTransfer = null
    ): ProductConfigurationCollectionResponseTransfer {
        $productConfigurationCollectionResponseTransfer ??= (new ProductConfigurationCollectionResponseTransfer())
            ->setProductConfigurations($productConfigurationCollectionRequestTransfer->getProductConfigurations());

        foreach ($this->productConfigurationValidatorRules as $productConfigurationValidatorRule) {
            $validProductConfigurationTransfers = $this->productConfigurationGrouper
                ->getValidProductConfigurationTransfers($productConfigurationCollectionResponseTransfer);

            if ($validProductConfigurationTransfers->count() === 0) {
                break;
            }

            $errorCollectionTransfer = $productConfigurationValidatorRule->validate(
                (clone $productConfigurationCollectionRequestTransfer)->setProductConfigurations($validProductConfigurationTransfers),
            );

            foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
                $productConfigurationCollectionResponseTransfer->addError($errorTransfer);
            }
        }

        return $productConfigurationCollectionResponseTransfer;
    }
}
