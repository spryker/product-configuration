<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\ProductConfiguration\Grouper;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;

class ProductConfigurationGrouper implements ProductConfigurationGrouperInterface
{
    /**
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function getValidProductConfigurationTransfers(
        ProductConfigurationCollectionResponseTransfer $productConfigurationCollectionResponseTransfer
    ): ArrayObject {
        $erroredEntityIdentifiers = $this->extractEntityIdentifiersFromErrorTransfers(
            $productConfigurationCollectionResponseTransfer->getErrors(),
        );

        /** @var \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $validProductConfigurationTransfers */
        $validProductConfigurationTransfers = new ArrayObject();

        foreach ($productConfigurationCollectionResponseTransfer->getProductConfigurations() as $entityIdentifier => $productConfigurationTransfer) {
            if (isset($erroredEntityIdentifiers[(string)$entityIdentifier])) {
                continue;
            }

            $validProductConfigurationTransfers->offsetSet($entityIdentifier, $productConfigurationTransfer);
        }

        return $validProductConfigurationTransfers;
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $productConfigurationTransfers
     * @param array<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $persistedProductConfigurationTransfers
     *
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer>
     */
    public function mergePersistedProductConfigurationTransfers(
        ArrayObject $productConfigurationTransfers,
        array $persistedProductConfigurationTransfers
    ): ArrayObject {
        /** @var \ArrayObject<array-key, \Generated\Shared\Transfer\ProductConfigurationTransfer> $mergedProductConfigurationTransfers */
        $mergedProductConfigurationTransfers = new ArrayObject();

        foreach ($productConfigurationTransfers as $entityIdentifier => $productConfigurationTransfer) {
            $mergedProductConfigurationTransfers->offsetSet(
                $entityIdentifier,
                $persistedProductConfigurationTransfers[$entityIdentifier] ?? $productConfigurationTransfer,
            );
        }

        return $mergedProductConfigurationTransfers;
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ErrorTransfer> $errorTransfers
     *
     * @return array<string, string>
     */
    protected function extractEntityIdentifiersFromErrorTransfers(ArrayObject $errorTransfers): array
    {
        $entityIdentifiers = [];

        foreach ($errorTransfers as $errorTransfer) {
            $entityIdentifiers[$errorTransfer->getEntityIdentifierOrFail()] = $errorTransfer->getEntityIdentifierOrFail();
        }

        return $entityIdentifiers;
    }
}
