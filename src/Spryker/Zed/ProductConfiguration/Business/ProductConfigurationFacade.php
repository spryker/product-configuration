<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business;

use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCriteriaTransfer;
use Spryker\Zed\Kernel\Business\AbstractFacade;

/**
 * @method \Spryker\Zed\ProductConfiguration\Persistence\ProductConfigurationRepositoryInterface getRepository()
 * @method \Spryker\Zed\ProductConfiguration\Business\ProductConfigurationBusinessFactory getFactory()
 */
class ProductConfigurationFacade extends AbstractFacade implements ProductConfigurationFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getProductConfigurationCollection(
        ProductConfigurationCriteriaTransfer $productConfigurationCriteriaTransfer
    ): ProductConfigurationCollectionTransfer {
        return $this->getFactory()
            ->createProductConfigurationReader()
            ->getProductConfigurationCollection($productConfigurationCriteriaTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function validateProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer {
        return $this->getFactory()
            ->createProductConfigurationValidator()
            ->validateCollection($productConfigurationCollectionRequestTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function createProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer {
        return $this->getFactory()
            ->createProductConfigurationCreator()
            ->createProductConfigurationCollection($productConfigurationCollectionRequestTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function updateProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer {
        return $this->getFactory()
            ->createProductConfigurationUpdater()
            ->updateProductConfigurationCollection($productConfigurationCollectionRequestTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getProductConfigurationTemplateCollection(
        ProductConfigurationTemplateCriteriaTransfer $productConfigurationTemplateCriteriaTransfer
    ): ProductConfigurationTemplateCollectionTransfer {
        return $this->getFactory()
            ->createProductConfigurationTemplateReader()
            ->getProductConfigurationTemplateCollection($productConfigurationTemplateCriteriaTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function expandProductConfigurationCollectionWithConfiguratorKeys(
        ProductConfigurationCollectionTransfer $productConfigurationCollectionTransfer
    ): ProductConfigurationCollectionTransfer {
        return $this->getFactory()
            ->createProductConfigurationConfiguratorKeyExpander()
            ->expandProductConfigurationCollectionWithConfiguratorKeys($productConfigurationCollectionTransfer);
    }
}
