# How It Works

- A container is registered completely with one PHP call to the TCA registry.
- Each container type is its own CType.
- Containers use their own `colPos` values. There are no fixed values, so containers do not interfere with existing backend layouts or other solutions.
- In the backend Page module, a container is rendered like a page of its own (see `Backend/Preview/GridRenderer`, called from `PageContentPreviewRenderingEvent` listeners).
- For clipboard and drag and drop, the wrapping element carries `<tx_container_parent>_<colPos>` in its `data-colpos` attribute instead of just the `colPos`. DataHandler hooks resolve this back into `tx_container_parent` and `colPos`.
- Translating a container also translates all its children. The children are not listed separately in the translation dialog.
- Copying or moving children of a container also copies or moves their translations.
