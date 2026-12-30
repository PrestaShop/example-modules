<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Demonstrates how a module customizes the PDF documents rendered by the Twig PDF renderer
 * (`pdf_twig_renderer` feature flag): invoices, credit slips, delivery slips and order returns.
 *
 * Every PDF block (header, footer, product tab...) is a Twig template identified by its name,
 * e.g. `footer` or `invoice/note-tab`. Before rendering one, the core dispatches:
 * - `actionPdfTemplatePathModifier`, to replace the template file;
 * - `actionPdfTemplateVariablesModifier`, to change the variables passed to it.
 *
 * Both hooks pass the value to change by reference.
 */
class DemoPdfTemplates extends Module
{
    public function __construct()
    {
        $this->name = 'demopdftemplates';
        $this->author = 'PrestaShop';
        $this->version = '1.0.0';
        $this->ps_versions_compliancy = ['min' => '9.3.0', 'max' => '9.99.99'];
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('PDF templates example');
        $this->description = $this->l('Demonstration of the hooks customizing the Twig templates of the PDF documents.');
    }

    public function install(): bool
    {
        return parent::install()
            && $this->registerHook([
                'actionPdfTemplatePathModifier',
                'actionPdfTemplateVariablesModifier',
            ]);
    }

    /**
     * Replaces the note block of the invoices with this module's own template.
     *
     * The replacement receives the same variables as the core template. The core keeps
     * its own template when the path set here is not an existing file.
     *
     * @param array{template_name: string, template_path: string|null} $params
     */
    public function hookActionPdfTemplatePathModifier(array $params): void
    {
        if ('invoice/note-tab' === $params['template_name']) {
            $params['template_path'] = __DIR__ . '/views/templates/pdf/invoice/note-tab.html.twig';
        }
    }

    /**
     * Adds a line to the footer of every PDF document.
     *
     * The footer already prints `free_text` (the "Legal free text" of the invoice options):
     * the line is appended to it, so the core template does not need to be replaced.
     *
     * @param array{template_name: string, variables: array<string, mixed>} $params
     */
    public function hookActionPdfTemplateVariablesModifier(array $params): void
    {
        if ('footer' !== $params['template_name']) {
            return;
        }

        $line = $this->l('Thank you for shopping with us!');
        $params['variables']['free_text'] = trim(($params['variables']['free_text'] ?? '') . ' ' . $line);
    }
}
