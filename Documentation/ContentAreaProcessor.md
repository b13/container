# Frontend Rendering with ContentAreaProcessor (TYPO3 v14+)

From TYPO3 v14 on you can use `ContentAreaProcessor` instead of `ContainerProcessor`. It detects whether the current element is a container, adds all its columns as content areas and loads each column only when the template uses it.

The content areas work with the `f:render.contentArea` and `f:render.record` ViewHelpers. On TYPO3 versions below 14 the processor does nothing and writes an error to the log.

## TypoScript

```typoscript
tt_content.b13-2cols-with-header-container < lib.contentElement
tt_content.b13-2cols-with-header-container {
    templateName = 2ColsWithHeader
    templateRootPaths {
        10 = EXT:container_example/Resources/Private/Templates
    }
    dataProcessing {
        100 = B13\Container\DataProcessing\ContentAreaProcessor
    }
}
```

## Options

| Option | Description | Default | Type |
| --- | --- | --- | --- |
| `contentId` | UID of the container to process | UID of the current content element, `$cObj->data['uid']` | `?int` |
| `as` | Variable name in `processedData` | `content` | `?string` |

## Template

Content areas are keyed by `colPos`:

```html
<f:if condition="{content.200}">
  <div class="header-children">{content.200 -> f:render.contentArea()}</div>
</f:if>
<f:if condition="{content.201}">
  <f:for each="{content.201}" as="record">
    {record -> f:render.record()}
  </f:for>
</f:if>
```
