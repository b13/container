# Frontend Rendering with ContainerProcessor

The frontend needs TypoScript for the new CType and a Fluid template. Put both into your site package or theme extension, next to your other content elements, and adapt `templateRootPaths` to your extension.

## TypoScript

Without options, the processor adds one variable `children_<colPos>` for every column of the container:

```typoscript
tt_content.b13-2cols-with-header-container < lib.contentElement
tt_content.b13-2cols-with-header-container {
    templateName = 2ColsWithHeader
    templateRootPaths {
        10 = EXT:container_example/Resources/Private/Templates
    }
    dataProcessing {
        100 = B13\Container\DataProcessing\ContainerProcessor
    }
}
```

You can also process single columns and choose the variable name:

```typoscript
tt_content.b13-2cols-with-header-container < lib.contentElement
tt_content.b13-2cols-with-header-container {
    templateName = 2ColsWithHeader
    templateRootPaths {
        10 = EXT:container_example/Resources/Private/Templates
    }
    dataProcessing {
        200 = B13\Container\DataProcessing\ContainerProcessor
        200 {
            colPos = 200
            as = children_200
        }
        201 = B13\Container\DataProcessing\ContainerProcessor
        201 {
            colPos = 201
            as = children_201
        }
    }
}
```

## Options

| Option | Description | Default | Type |
| --- | --- | --- | --- |
| `contentId` | UID of the container to process | UID of the current content element, `$cObj->data['uid']` | `?int` |
| `colPos` | Column to process | empty: all columns, each as `children_<colPos>` | `?int` |
| `as` | Variable name in `processedData`, only used together with `colPos` | `children` | `?string` |
| `skipRenderingChildContent` | Do not render the children; `renderedContent` is then missing on each child | empty | `?int` |

## Template

Name the template exactly as `templateName` in TypoScript, here `2ColsWithHeader.html`. The file name is case-sensitive.

```html
<f:for each="{children_200}" as="record">
    {record.header} <br>
    <f:format.raw>
        {record.renderedContent}
    </f:format.raw>
</f:for>

<f:for each="{children_201}" as="record">
    {record.header} <br>
    <f:format.raw>
        {record.renderedContent}
    </f:format.raw>
</f:for>
```

The variable names are `children_200` and `children_201` in both TypoScript variants above.
