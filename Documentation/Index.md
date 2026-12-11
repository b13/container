# Container

EXT:container adds nested content elements ("containers" or "grids") to TYPO3. Each container is its own content type (CType) with its own columns, registered with one PHP call and rendered with Fluid.

There are no predefined containers. You build exactly the grids a project needs.

## Features

- Containers as custom TYPO3 content elements, each with its own CType
- Multilanguage support, connected and free mode (mixed mode is not supported)
- Workspaces support
- Column restrictions: allowed and disallowed content types and a maximum number of elements per column (on TYPO3 v13 with EXT:content_defender)
- Frontend rendering through a data processor and Fluid templates

## Contents

| Chapter | What It Covers |
|---|---|
| [Why Container](Introduction.md) | The design goals, and what the extension deliberately leaves out |
| [Installation](Installation.md) | Composer install, a first container, EXT:content_defender on TYPO3 v13 |
| [Registering a Container](Registration.md) | The registry call, column restrictions, every configuration setter |
| [Frontend Rendering with ContainerProcessor](FrontendRendering.md) | TypoScript, processor options and the Fluid template |
| [Frontend Rendering with ContentAreaProcessor](ContentAreaProcessor.md) | The same with the content areas of TYPO3 v14 |
| [PSR-14 Events](Events.md) | Changing the configuration and the backend preview |
| [How It Works](Concepts.md) | CTypes, `colPos` values, page module, translations |
| [Migrating to Container](Migration.md) | How children are stored, for migrations from other grid extensions |
| [Console Commands](ConsoleCommands.md) | Checking and repairing container data |
| [Tests and Coding Guidelines](Development.md) | Running the test suites, contributing |

A complete minimal example lives in [EXT:container_example](https://github.com/b13/container-example).

## Where to Start

**New to Container?** Read [Installation](Installation.md), then
[Registering a Container](Registration.md): one registry call and one Fluid
template are all a first container needs.

**Coming from another grid extension?** [How It Works](Concepts.md) explains
how containers store their children, and
[Migrating to Container](Migration.md) lists what a migration has to write.

**Upgrading to TYPO3 v14?** Look at
[Frontend Rendering with ContentAreaProcessor](ContentAreaProcessor.md) before
you touch your templates.
