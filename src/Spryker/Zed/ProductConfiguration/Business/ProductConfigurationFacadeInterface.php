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

interface ProductConfigurationFacadeInterface
{
    /**
     * Specification:
     * - Fetches a collection of product configurations from the storage.
     * - Uses `ProductConfigurationCriteriaTransfer.ProductConfigurationConditions.productConfigurationIds` to filter product configurations by productConfigurationIds.
     * - Uses `ProductConfigurationCriteriaTransfer.ProductConfigurationConditions.uuids` to filter product configurations by uuids.
     * - Uses `ProductConfigurationCriteriaTransfer.ProductConfigurationConditions.skus` to filter product configurations by the SKUs of their concrete products.
     * - Uses `ProductConfigurationCriteriaTransfer.SortTransfer.field` to set the `order by` field.
     * - Uses `ProductConfigurationCriteriaTransfer.SortTransfer.isAscending` to set ascending order otherwise will be used descending order.
     * - Uses `ProductConfigurationCriteriaTransfer.PaginationTransfer.{limit, offset}` to paginate result with limit and offset.
     * - Uses `ProductConfigurationCriteriaTransfer.PaginationTransfer.{page, maxPerPage}` to paginate result with page and maxPerPage.
     * - Sets `ProductConfigurationTransfer.updatedAt` to the time of the last change of the product configuration.
     * - Returns `ProductConfigurationCollectionTransfer` filled with found product configurations.
     *
     * @api
     */
    public function getProductConfigurationCollection(
        ProductConfigurationCriteriaTransfer $productConfigurationCriteriaTransfer
    ): ProductConfigurationCollectionTransfer;

    /**
     * Specification:
     * - Validates `ProductConfigurationCollectionRequestTransfer.productConfigurations`.
     * - Persists nothing.
     * - Validates each product configuration with the first applicable `ProductConfigurationValidatorStrategyPluginInterface` plugin.
     * - Adds the error `product_configuration.validation.configurator_key_not_supported` for a product configuration without an applicable plugin when `ProductConfigurationCollectionRequestTransfer.isValidatorRequired` is true.
     * - Treats a product configuration without an applicable plugin as valid otherwise.
     * - Sets `ErrorTransfer.entityIdentifier` to the index of the invalid product configuration in the request.
     * - Returns `ProductConfigurationCollectionResponseTransfer` with the given product configurations and every error found.
     *
     * @api
     */
    public function validateProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer;

    /**
     * Specification:
     * - Requires `ProductConfigurationTransfer.fkProduct` and `ProductConfigurationTransfer.configuratorKey` for each product configuration.
     * - Adds the error `product_configuration.validation.product_not_found` for a `fkProduct` that is not the ID of an existing concrete product.
     * - Adds the error `product_configuration.validation.product_configuration_not_unique` for a `fkProduct` that already has a product configuration or that an earlier product configuration of the request uses.
     * - Validates the other product configurations the same way as `validateProductConfigurationCollection()` does.
     * - Uses `ProductConfigurationCollectionRequestTransfer.isTransactional`, `true` when not set: when an error is found, persists nothing and returns the errors.
     * - Persists the valid product configurations and returns the errors of the invalid ones otherwise.
     * - Sets `ProductConfigurationTransfer.defaultDisplayData` with the first applicable `ProductConfigurationDefaultDisplayDataStrategyPluginInterface` plugin.
     * - Keeps the given `ProductConfigurationTransfer.defaultDisplayData` when no plugin is applicable.
     * - Persists the properties that are set on each product configuration.
     * - Returns `ProductConfigurationCollectionResponseTransfer` with the product configurations in the order of the request, the persisted ones with their IDs, and the errors.
     *
     * @api
     */
    public function createProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer;

    /**
     * Specification:
     * - Requires `ProductConfigurationTransfer.idProductConfiguration` for each product configuration.
     * - Adds the error `product_configuration.validation.product_configuration_not_found` for an `idProductConfiguration` that does not exist.
     * - Expands each existing product configuration with the stored values of the properties it does not set.
     * - Validates the expanded product configurations the same way as `validateProductConfigurationCollection()` does, so the stored `configuratorKey` applies when the request does not set one.
     * - Does not validate a product configuration that does not exist.
     * - Uses `ProductConfigurationCollectionRequestTransfer.isTransactional`, `true` when not set: when an error is found, persists nothing and returns the errors.
     * - Persists the valid product configurations and returns the errors of the invalid ones otherwise.
     * - Sets `ProductConfigurationTransfer.defaultDisplayData` with the first applicable `ProductConfigurationDefaultDisplayDataStrategyPluginInterface` plugin.
     * - Keeps the given or stored `ProductConfigurationTransfer.defaultDisplayData` when no plugin is applicable.
     * - Adds the error `product_configuration.validation.product_configuration_not_found` for a product configuration deleted after the validation.
     * - Rolls back the update of the other product configurations in that case when the request is transactional.
     * - Returns `ProductConfigurationCollectionResponseTransfer` with the expanded product configurations in the order of the request, and the errors.
     *
     * @api
     */
    public function updateProductConfigurationCollection(
        ProductConfigurationCollectionRequestTransfer $productConfigurationCollectionRequestTransfer
    ): ProductConfigurationCollectionResponseTransfer;

    /**
     * Specification:
     * - Returns the starter default configuration files of the configurators, one per `ProductConfigurationTemplatePluginInterface` plugin, in the order of the plugins.
     * - Each returned product configuration template file has `configuratorKey` and `filePath` set.
     * - Returns the file paths only. The caller reads a file when it needs its content.
     * - Uses `ProductConfigurationTemplateCriteriaTransfer.productConfigurationTemplateConditions.configuratorKeys` to return only the templates of these configurators.
     * - Ignores `ProductConfigurationTemplateCriteriaTransfer.sortCollection` and `ProductConfigurationTemplateCriteriaTransfer.pagination`.
     *
     * @api
     */
    public function getProductConfigurationTemplateCollection(
        ProductConfigurationTemplateCriteriaTransfer $productConfigurationTemplateCriteriaTransfer
    ): ProductConfigurationTemplateCollectionTransfer;

    /**
     * Specification:
     * - Expands each product configuration without `configuratorKey` with the key of its configurator, determined from `ProductConfigurationTransfer.defaultConfiguration`.
     * - Uses the first `ProductConfigurationConfiguratorKeyResolverPluginInterface` plugin that recognizes the default configuration.
     * - Leaves `configuratorKey` empty when no plugin recognizes the default configuration.
     * - Keeps a `configuratorKey` that is already set.
     * - Returns the expanded `ProductConfigurationCollectionTransfer`.
     *
     * @api
     */
    public function expandProductConfigurationCollectionWithConfiguratorKeys(
        ProductConfigurationCollectionTransfer $productConfigurationCollectionTransfer
    ): ProductConfigurationCollectionTransfer;
}
