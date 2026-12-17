<?php

/**
 * Renders the preview samples that reuse a real core block and the template
 * resolved for the active theme (messages, breadcrumbs, pager).
 *
 * SPDX-FileCopyrightText: 2026 Maho <https://mahocommerce.com>
 * SPDX-License-Identifier: OSL-3.0
 * @package Empiricompany_ThemeKit
 */

declare(strict_types=1);

class Empiricompany_ThemeKit_Block_Preview extends Mage_Core_Block_Template
{
    public function getMessagesPreviewHtml(): string
    {
        $messages = $this->getLayout()?->createBlock('core/messages');
        if (!$messages instanceof Mage_Core_Block_Messages) {
            return '';
        }

        $messages->addSuccess($this->__('The product has been added to your shopping cart.'));
        $messages->addNotice($this->__('Please enter a valid postal code.'));
        $messages->addWarning($this->__('Some items are no longer available in the requested quantity.'));
        $messages->addError($this->__('An error occurred while processing your request.'));

        return (string) $messages->toHtml();
    }

    public function getBreadcrumbsPreviewHtml(): string
    {
        $breadcrumbs = $this->getLayout()?->createBlock('page/html_breadcrumbs');
        if (!$breadcrumbs instanceof Mage_Page_Block_Html_Breadcrumbs) {
            return '';
        }

        $breadcrumbs->addCrumb('home', [
            'label' => $this->__('Home'),
            'title' => $this->__('Home'),
            'link' => '#navigation',
        ]);
        $breadcrumbs->addCrumb('category', [
            'label' => $this->__('Category'),
            'title' => $this->__('Category'),
            'link' => '#commerce',
        ]);
        $breadcrumbs->addCrumb('product', [
            'label' => $this->__('Demo product'),
            'title' => $this->__('Demo product'),
            'link' => '#commerce',
        ]);

        return (string) $breadcrumbs->toHtml();
    }

    public function getPagerPreviewHtml(): string
    {
        // The pager reads count() as the current page size; this in-memory
        // collection has no paging slice, so cap it to the requested limit.
        $collection = new class extends Maho\Data\Collection {
            #[\Override]
            public function count(): int
            {
                $items = $this->getItems();
                return max(0, $this->_pageSize ? min(count($items), $this->_pageSize) : count($items));
            }
        };
        for ($i = 1; $i <= 30; $i++) {
            $collection->addItem(new Maho\DataObject(['id' => $i]));
        }

        $pager = $this->getLayout()?->createBlock('page/html_pager');
        if (!$pager instanceof Mage_Page_Block_Html_Pager) {
            return '';
        }

        $pager->setCollection($collection);

        return (string) $pager->toHtml();
    }
}
