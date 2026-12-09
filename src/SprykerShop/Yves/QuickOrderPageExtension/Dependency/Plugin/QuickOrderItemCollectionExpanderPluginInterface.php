<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin;

/**
 * Use this plugin interface to change the rows of a text order or an uploaded file before quick order resolves them by SKU.
 */
interface QuickOrderItemCollectionExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the quick order items that were parsed from a text order or an uploaded file.
     * - Executed before the items are resolved by SKU; not executed for the items of the quick order form.
     * - Can replace one item with several items (for example, one per matched product) or change the SKU of an item.
     * - Returns the items in the order they are shown.
     *
     * @api
     *
     * @param list<\Generated\Shared\Transfer\QuickOrderItemTransfer> $quickOrderItemTransfers
     *
     * @return list<\Generated\Shared\Transfer\QuickOrderItemTransfer>
     */
    public function expand(array $quickOrderItemTransfers): array;
}
