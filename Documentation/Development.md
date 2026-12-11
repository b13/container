# Tests and Coding Guidelines

Run the tests the way GitHub Actions does, with Docker or Podman:

```bash
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s composerInstall
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s unit
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s functional
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s acceptance
```

For example `-t 14 -p 8.4`. `Build/Scripts/runTests.sh -h` lists all options.

Check the coding guidelines:

```bash
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s cgl -n
Build/Scripts/runTests.sh -t <TYPO3 version> -p <PHP version> -s phpstan
```

To run the tests without containers, on a local PHP and database, follow `Tests/README.md`.

Bugs and feature requests: [GitHub issues](https://github.com/b13/container/issues).
