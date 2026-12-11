# Migrating to Container

To migrate existing nested content, for example from EXT:gridelements, you need to know how Container stores its data:

- A child's `pid` always matches the `pid` of its container.
- A child's `tx_container_parent` holds the `uid` of its container.
- `sorting` is page-wide, so it is consistent for all elements in the same `colPos`.
- A translated element's `l18n_parent` points to its translation origin, if it has one.
- A translated child's `tx_container_parent` does **not** point to the translated container, but to the container in the default language.
- In connected mode, a translated container has the same CType as its translation origin.
- A container does not store the number of its children. There is no counterpart to `tx_gridelements_children`.

A typical translated container with its children:

```
+------+-----+------------------+-------------+-----------+--------+---------------------+---------+
| uid  | pid | sys_language_uid | l18n_parent | CType     | colPos | tx_container_parent | sorting |
+------+-----+------------------+-------------+-----------+--------+---------------------+---------+
|  123 |  15 |                0 |           0 | 2_columns |      0 |                   0 |     256 |
|  321 |  15 |                0 |           0 | text      |    100 |                 123 |     512 |
|  322 |  15 |                0 |           0 | text      |    100 |                 123 |     768 |
|  330 |  15 |                0 |           0 | text      |    101 |                 123 |    1024 |
| 1123 |  15 |                1 |         123 | 2_columns |      0 |                   0 |    1280 |
| 1321 |  15 |                1 |         321 | text      |    100 |                 123 |     640 |
| 1322 |  15 |                1 |         322 | text      |    100 |                 123 |     896 |
| 1330 |  15 |                1 |         330 | text      |    101 |                 123 |    1152 |
+------+-----+------------------+-------------+-----------+--------+---------------------+---------+
```

After a migration, check the data with the [console commands](ConsoleCommands.md), starting with `container:integrity` and `container:sorting`.
