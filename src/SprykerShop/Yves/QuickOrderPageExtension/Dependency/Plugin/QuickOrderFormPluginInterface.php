<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin;

use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;

interface QuickOrderFormPluginInterface
{
    /**
     * Specification:
     * - Returns true if the plugin should be active for the current configuration.
     * - Allows conditional rendering and handling of plugin forms.
     *
     * @api
     */
    public function isApplicable(): bool;

    /**
     * Specification:
     * - Creates and returns the form to be rendered in the quick order page.
     *
     * @api
     */
    public function createForm(): FormInterface;

    /**
     * Specification:
     * - Handles the form submission and returns the resulting quick order items.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\QuickOrderItemTransfer>
     */
    public function handleForm(FormInterface $form, Request $request): array;
}
