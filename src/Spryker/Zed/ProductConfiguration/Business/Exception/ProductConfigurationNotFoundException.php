<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfiguration\Business\Exception;

use Exception;

class ProductConfigurationNotFoundException extends Exception
{
    /**
     * @param list<string> $entityIdentifiers
     */
    public function __construct(protected array $entityIdentifiers)
    {
        parent::__construct(sprintf('Product configurations not found at the request indexes: %s.', implode(', ', $entityIdentifiers)));
    }

    /**
     * @return list<string>
     */
    public function getEntityIdentifiers(): array
    {
        return $this->entityIdentifiers;
    }
}
