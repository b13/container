# Console Commands

Container ships commands to check and repair containers and their children. Run them with `vendor/bin/typo3` (Composer mode) or `typo3/sysext/core/bin/typo3` (classic mode).

## Checking

```bash
# Check the integrity of containers
vendor/bin/typo3 container:integrity

# Check the sorting of container children (all pages, or one page)
vendor/bin/typo3 container:sorting
vendor/bin/typo3 container:sorting 123

# Check the sorting of records in the page columns
vendor/bin/typo3 container:sorting-in-page
```

## Repairing

`container:sorting` and `container:sorting-in-page` only report until you add `--apply`:

```bash
# Fix the sorting of container children on page 123
vendor/bin/typo3 container:sorting 123 --apply
```

Both accept `--enable-logging` to turn on DataHandler logging. Use it for debugging only, not in production.

The following commands change data immediately. Make a database backup first.

| Command | What it does |
| --- | --- |
| `container:fixLanguageMode` | Connects the children of a connected container where possible, otherwise switches the container to free mode |
| `container:fixContainerParentForConnectedMode` | Points `tx_container_parent` of children in connected mode to the container in the default language |
| `container:deleteChildrenWithWrongPid` | Deletes children whose `pid` differs from their container's `pid` |
| `container:deleteChildrenWithNonExistingParent` | Deletes children whose container no longer exists (shown as unused in the backend) |
| `container:deleteChildrenWithUnusedColPos` | Deletes children in a `colPos` the container's CType does not have (shown as unused in the backend) |
