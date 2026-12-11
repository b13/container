# PSR-14 Events

## BeforeContainerConfigurationIsAppliedEvent

`B13\Container\Events\BeforeContainerConfigurationIsAppliedEvent` is dispatched before a container configuration is registered. Use it to:

- change the configuration of containers that a third-party extension registers
- apply the same setting to all or a group of containers, for example a common grid template
- skip the registration of a container entirely with `skip()`

`getContainerConfiguration()` returns the `ContainerConfiguration` object. The CType and the grid structure cannot be changed, the column properties can.

## BeforeContainerPreviewIsRenderedEvent

`B13\Container\Events\BeforeContainerPreviewIsRenderedEvent` is dispatched before the backend preview of a container is rendered. `getView()` returns the view, so you can add variables or change template paths. `getContainer()` and `getGrid()` give access to the container and its grid.
