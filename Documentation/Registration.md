# Registering a Container

A container is registered with one call to the container registry. Put it in your site package or theme extension under `Configuration/TCA/Overrides/`. Any file name works; `tt_content.php` is the usual choice because it matches the table.

This example registers a two-column container with a full-width header row:

```php
\TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\B13\Container\Tca\Registry::class)->configureContainer(
    (
        new \B13\Container\Tca\ContainerConfiguration(
            'b13-2cols-with-header-container', // CType
            '2 Column Container With Header', // label
            'Some Description of the Container', // description
            [
                [
                    ['name' => 'header', 'colPos' => 200, 'colspan' => 2, 'allowedContentTypes' => 'header, textmedia']
                ],
                [
                    ['name' => 'left side', 'colPos' => 201],
                    ['name' => 'right side', 'colPos' => 202]
                ]
            ] // grid configuration
        )
    )
    // optional icon
    ->setIcon('EXT:container_example/Resources/Public/Icons/b13-2cols-with-header-container.svg')
);
```

The grid configuration is a list of rows, each row a list of columns. Every column needs a `name` and a `colPos` that is unique within the container. `colspan` works like in backend layouts.

In the page module the container shows this grid. EXT:container_example, where the screenshot comes from, also limits "right side" to one element (`maxitems`), so that column has no "Create new content" button once it holds one:

![The backend preview of a single "2 Column Container With Header" element: the container's header bar on top, below it the grid with the column names "header", "left side" and "right side", each holding the content element placed in it: "What we do for you", "Planning" and "Support".](Images/container-backend-preview.png)

## What the Registry Does

- adds the CType to the content type select field
- registers the icon
- adds the Page TSconfig for the New Content Element Wizard
- sets a minimal `showitem` for the CType: header, appearance (frames and links), categories and the "Extended" tab
- stores the configuration in `$GLOBALS['TCA']['tt_content']['containerConfiguration'][<CType>]` for further use

The wizard entry is what an editor sees first. By default every container lands on a tab of its own, "Container"; `setGroup` moves it to another tab, `setRegisterInNewContentElementWizard(false)` hides it:

![The "New Page Content" wizard of the TYPO3 backend on its "Container" tab, next to the tabs "Typical page content", "Lists", "Menu" and "Special elements". The tab lists the two containers registered by EXT:container_example, "2 Column Container With Header" and "2 Column", each with its icon, label and description.](Images/new-content-element-wizard.png)

## Column Restrictions

A column can limit which content types editors add to it. How you write the restriction depends on the TYPO3 version.

**TYPO3 v14:** use `allowedContentTypes` and `disallowedContentTypes`, each a comma-separated list of CTypes. TYPO3 Core checks them, no further extension is needed. In the page module, a type that is not allowed in a column is marked as such.

```php
['name' => 'header', 'colPos' => 200, 'colspan' => 2, 'allowedContentTypes' => 'header, textmedia'],
```

**TYPO3 v13:** restrictions need [EXT:content_defender](https://extensions.typo3.org/extension/content_defender). Use `allowed` and `disallowed` instead, for example `'allowed' => ['CType' => 'header, textmedia']`. On TYPO3 v14 these keys still work but trigger a deprecation notice. A project that runs on both versions can set both pairs of keys.

**Maximum number of elements:** `maxitems` limits how many elements a column holds. Once the limit is reached, the page module no longer shows the "Create new content" button in that column. Saving, copying and moving are checked against the limit too: on TYPO3 v14 by Container itself, on TYPO3 v13 by EXT:content_defender.

Restrictions can also be changed later in a listener for `BeforeContainerConfigurationIsAppliedEvent`, see [PSR-14 Events](Events.md).

## ContainerConfiguration Reference

All setters return the configuration object, so calls can be chained.

| Method | What It Does | Default |
| --- | --- | --- |
| `setIcon(string)` | Icon file or existing icon identifier | `Extension.svg` of EXT:container |
| `setDescription(string)` | Description shown in the New Content Element Wizard | constructor argument |
| `setBackendTemplate(?string)` | Template for the backend preview | `Container.html` |
| `disableBackendTemplate()` | No backend template for this CType, short for `setBackendTemplate(null)`. Use it when another preview mechanism renders the element | — |
| `setGridTemplate(string)` | Template for the grid | `Grid.html` |
| `setGridPartialPaths(array)`, `addGridPartialPath(string)` | Partial root paths for the grid | the partials of EXT:backend and EXT:container |
| `setGridLayoutPaths(array)`, `addGridLayoutPath(string)` | Layout root paths for the grid | `[]` |
| `setSaveAndCloseInNewContentElementWizard(bool)` | Save and close directly from the New Content Element Wizard | `true` |
| `setRegisterInNewContentElementWizard(bool)` | Show the container in the New Content Element Wizard | `true` |
| `setGroup(string)` | Group used as optgroup in the CType select and as tab in the New Content Element Wizard | `container` |
| `setRelativeToField(string)` | Insert the CType item relative to an existing item | `''` |
| `setRelativePosition(string)` | `before`, `after` or `replace`, used with `setRelativeToField` | `''` |
| `setDefaultValues(array)` | Default values for the New Content Element Wizard item | `[]` |

The default templates live in `EXT:container/Resources/Private/Templates/`, the
default icon in `EXT:container/Resources/Public/Icons/`, and the default partial
root paths are `EXT:backend/Resources/Private/Partials/` and
`EXT:container/Resources/Private/Partials/`.

## Icons Shipped with Container

You can use these icons from `EXT:container/Resources/Public/Icons/`:

- `container-1col.svg`
- `container-2col.svg`
- `container-2col-left.svg`
- `container-2col-right.svg`
- `container-3col.svg`
- `container-4col.svg`
