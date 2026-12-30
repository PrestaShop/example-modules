# PDF templates example (`demopdftemplates`)

Demonstration module for the **Twig PDF renderer** and its hooks customizing the templates of the PDF documents: invoices, credit slips, delivery slips and order returns.

Once installed with the `pdf_twig_renderer` feature flag enabled, the invoices show a "Returns" block in place of the note block, and every PDF document gets an extra line in its footer.

## What it demonstrates

- **Replacing a template file** with `actionPdfTemplatePathModifier`: the `invoice/note-tab` block is rendered from the module's `views/templates/pdf/invoice/note-tab.html.twig`.
- **Changing the variables of a template** with `actionPdfTemplateVariablesModifier`: the `footer` block gets a line appended to its `free_text` variable, without replacing the core template.

## Requirements

- PrestaShop **9.3.0** or later.
- The **`pdf_twig_renderer` feature flag** enabled: *Advanced Parameters > New & Experimental Features > PDF Twig renderer*.

With the flag disabled, or when a module is hooked on `actionGetPdfRenderer` or `actionGetPdfTemplateObject`, PDF documents keep the legacy Smarty rendering and these hooks are not called.

## Install

```bash
# from the PrestaShop root
php bin/console prestashop:module install demopdftemplates
```

Then enable the feature flag and download an invoice from an order page of the back office.

## The hooks

Every PDF block is a Twig template identified by its name, the path of the core template under `src/PrestaShopBundle/Resources/views/Pdf/` without the `.html.twig` extension: `header`, `footer`, `invoice/product-tab`, `order-slip/total-tab`... Both hooks are called before each block is rendered, and pass the value to change **by reference**.

| Hook | Parameters | Use |
|---|---|---|
| `actionPdfTemplatePathModifier` | `template_name`, `template_path` (by reference) | Set `template_path` to the absolute path of another Twig file. A path that is not an existing file is ignored, and the core or theme template is rendered. |
| `actionPdfTemplateVariablesModifier` | `template_name`, `variables` (by reference) | Add, change or remove the variables passed to the template. |

```php
public function hookActionPdfTemplatePathModifier(array $params): void
{
    if ('invoice/note-tab' === $params['template_name']) {
        $params['template_path'] = __DIR__ . '/views/templates/pdf/invoice/note-tab.html.twig';
    }
}
```

A replacement template receives the same variables as the core template it replaces: start from a copy of the core file. It is rendered on its own, so it does not extend or include the core template.

## Themes

A theme overrides a PDF template without any module: `themes/{theme}/pdf/{name}.html.twig`, e.g. `themes/mytheme/pdf/invoice/note-tab.html.twig`. The theme of the shop the order belongs to is used. A module template set with `actionPdfTemplatePathModifier` takes precedence over the theme one.

Smarty overrides of the legacy renderer (`themes/{theme}/pdf/*.tpl`) are not used by the Twig renderer.

## Files

| File | Role |
|---|---|
| `demopdftemplates.php` | Module class: hook registration and hook callbacks |
| `views/templates/pdf/invoice/note-tab.html.twig` | Replacement of the core `invoice/note-tab` template |
