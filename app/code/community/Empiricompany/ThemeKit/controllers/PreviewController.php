<?php

/**
 * Developer preview of the storefront UI elements.
 *
 * Available only to the IPs allowed in Developer Client Restrictions
 * (dev/restrict/allow_ips); an empty list keeps the core default of allowing
 * everybody. The page is hidden from indexing and never cached.
 *
 * SPDX-FileCopyrightText: 2026 Maho <https://mahocommerce.com>
 * SPDX-License-Identifier: OSL-3.0
 * @package Empiricompany_ThemeKit
 */

declare(strict_types=1);

class Empiricompany_ThemeKit_PreviewController extends Mage_Core_Controller_Front_Action
{
    #[Maho\Config\Route('/theme-kit-dev', name: 'theme_kit_preview', methods: ['GET'])]
    public function indexAction(): void
    {
        if (!Mage::helper('core')->isDevAllowed()) {
            $this->_forward('noRoute');
            return;
        }

        $response = $this->getResponse();
        if ($response instanceof Mage_Core_Controller_Response_Http) {
            $response->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
            $response->setHeader('Cache-Control', 'no-store', true);
        }

        $this->loadLayout(['default', 'theme_kit_preview']);

        $head = $this->getLayout()->getBlock('head');
        if ($head instanceof Mage_Page_Block_Html_Head) {
            $head->setTitle($this->__('Theme Kit UI Preview'));
            $head->setDescription($this->__('UI elements preview rendered with the active storefront theme.'));
            $head->setKeywords($this->__('theme, ui, preview'));
            $head->setRobots('noindex, nofollow');
            $head->setData('hreflang', ['']);
        }

        $this->renderLayout();
    }
}
