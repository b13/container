# Why Container

At b13 we supported and used EXT:gridelements for a long time, and we are thankful for it. Over the years we ran into the same pain points with every grid solution we evaluated, so we built Container with these goals:

- **One extension across TYPO3 versions.** The same extension works with several TYPO3 Core versions, which supports our [TYPO3 upgrade strategy](https://b13.com/services/typo3-upgrade?utm_source=container&utm_medium=docs).
- **No fixed `colPos` values.** Every container defines its own `colPos` values, fully compatible with TYPO3 Core.
- **Tested multilanguage and workspaces behaviour.**
- **It does one thing.** Container only adds tools to create and render container elements. There are no FlexForms, no permission handling and no custom rendering.
- **One CType per grid.** This keeps every container as close as possible to how TYPO3 Core handles content elements.
- **Configuration in one place.** A container is defined in a single registration call.
- **Progressive development.** We needed custom containers while working on TYPO3 v10 sprint releases and did not want to wait for an LTS version.

In the page module, a container is an ordinary content element with a grid of its own. Editors place content into its columns the same way they do into the columns of the page:

![The TYPO3 page module with a "2 Column Container With Header" below an ordinary text element. The container shows its own grid: a header column spanning the full width with one element, and a left and a right column below it with one text element each. Every column has its own "Create new content" button, except "right side", which takes one element and already holds it.](Images/page-module-container.png)

Examples, use cases and best practices: [container blog series on b13.com](https://b13.com/knowledge/flexible-containers-and-grids-for-typo3?utm_source=container&utm_medium=docs).
