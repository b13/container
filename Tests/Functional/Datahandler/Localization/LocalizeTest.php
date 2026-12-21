<?php

declare(strict_types=1);

namespace B13\Container\Tests\Functional\Datahandler\Localization;

/*
 * This file is part of TYPO3 CMS-based extension "container" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\Container\Tests\Functional\Datahandler\AbstractDatahandler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;

class LocalizeTest extends AbstractDatahandler
{
    #[Test]
    public function copyChildToLanguageFixContainerParent(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyChildToLanguageFixContainerParent.csv');
        $cmdmap = [
            'tt_content' => [
                72 => [
                    'copyToLanguage' => 1,
                ],
            ],
        ];

        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyChildToLanguageFixContainerParentResult.csv');
    }

    #[Test]
    public function copyContainerToLanguageCopiesChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageCopiesChildren.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'copyToLanguage' => 1,
                ],
            ],
        ];

        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageCopiesChildrenResult.csv');
    }

    #[Test]
    public function copyContainerToLanguageWithExistingCopyDoesNotFail(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageWithExistingCopyDoesNotFail.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'copyToLanguage' => 1,
                ],
            ],
        ];

        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageWithExistingCopyDoesNotFailResult.csv');
    }

    #[Test]
    public function localizeContainerLocalizeChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerLocalizeChildren.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerLocalizeChildrenResult.csv');
    }

    #[Test]
    public function localizeContainerKeepsHiddenStateOfChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerKeepsHiddenStateOfChildren.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerKeepsHiddenStateOfChildrenResult.csv');
    }

    #[Test]
    public function copyContainerToLanguageKeepsHiddenStateOfChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageKeepsHiddenStateOfChildren.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'copyToLanguage' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyContainerToLanguageKeepsHiddenStateOfChildrenResult.csv');
    }

    #[Test]
    public function localizeNestedContainerKeepsDefaultLanguageParent(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeNestedContainerKeepsDefaultLanguageParent.csv');
        $cmdmap = [
            'tt_content' => [
                1 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeNestedContainerKeepsDefaultLanguageParentResult.csv');
    }

    #[Test]
    public function localizeContainerFromNonDefaultLanguageLocalizeChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerFromNonDefaultLanguageLocalizeChildren.csv');
        $cmdmap = [
            'tt_content' => [
                21 => [
                    'localize' => 2,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeContainerFromNonDefaultLanguageLocalizeChildrenResult.csv');
    }

    #[Test]
    public function copyToLanguageContainerFromNonDefaultLanguageLocalizeChildren(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyToLanguageContainerFromNonDefaultLanguageLocalizeChildren.csv');
        $cmdmap = [
            'tt_content' => [
                21 => [
                    'copyToLanguage' => 2,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyToLanguageContainerFromNonDefaultLanguageLocalizeChildrenResult.csv');
    }

    #[Test]
    public function copyToLanguageContainerFromNonDefaultLanguageLocalizeChildrenWhenCopiedFromFreeMode(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyToLanguageContainerFromNonDefaultLanguageLocalizeChildrenWhenCopiedFromFreeMode.csv');
        $cmdmap = [
            'tt_content' => [
                51 => [
                    'copyToLanguage' => 2,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/CopyToLanguageContainerFromNonDefaultLanguageLocalizeChildrenWhenCopiedFromFreeModeResult.csv');
    }

    #[Test]
    public function localizeChildFailedIfContainerIsInFreeMode(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildFailedIfContainerIsInFreeMode.csv');
        $cmdmap = [
            'tt_content' => [
                72 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildFailedIfContainerIsInFreeModeResult.csv');
        self::assertNotEmpty($this->dataHandler->errorLog, 'dataHander error log is empty');
    }

    #[Test]
    public function localizeChildFailedIfContainerIsNotTranslated(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildFailedIfContainerIsNotTranslated.csv');
        $cmdmap = [
            'tt_content' => [
                72 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildFailedIfContainerIsNotTranslatedResult.csv');
        self::assertNotEmpty($this->dataHandler->errorLog, 'dataHander error log should be empty');
    }

    #[Test]
    public function localizeChildKeepsRelationsIfContainerIsInConnectedMode(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildKeepsRelationsIfContainerIsInConnectedMode.csv');
        $cmdmap = [
            'tt_content' => [
                82 => [
                    'localize' => 1,
                ],
            ],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeChildKeepsRelationsIfContainerIsInConnectedModeResult.csv');
    }

    public static function localizeTwoContainerKeepsParentIndependedOnOrderDataProvider(): array
    {
        return [
            [
                'cmdmap' => [
                    'tt_content' => [
                        91 => ['localize' => 1],
                        1 => ['localize' => 1],
                    ],
                ],
                'dataset' => 'Dataset1',
            ],
            [
                'cmdmap' => [
                    'tt_content' => [
                        1 => ['localize' => 1],
                        91 => ['localize' => 1],
                    ],
                ],
                'dataset' => 'Dataset2',
            ],
        ];
    }

    #[Test]
    #[DataProvider('localizeTwoContainerKeepsParentIndependedOnOrderDataProvider')]
    public function localizeTwoContainerKeepsParentIndependedOnOrder(array $cmdmap, string $dataset): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeTwoContainerKeepsParentIndependedOnOrder.csv');
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeTwoContainerKeepsParentIndependedOnOrder' . $dataset . 'Result.csv');
    }

    public static function localizeWithCopyTwoContainerChangeParentIndependedOnOrderDataProvider(): array
    {
        return [
            [
                'cmdmap' => [
                    'tt_content' => [
                        91 => ['copyToLanguage' => 1],
                        1 => ['copyToLanguage' => 1],
                    ],
                ],
                'dataset' => 'Dataset1',
            ],
            [
                'cmdmap' => [
                    'tt_content' => [
                        1 => ['copyToLanguage' => 1],
                        91 => ['copyToLanguage' => 1],
                    ],
                ],
                'dataset' => 'Dataset2',
            ],
        ];
    }

    #[Test]
    #[DataProvider('localizeWithCopyTwoContainerChangeParentIndependedOnOrderDataProvider')]
    public function localizeWithCopyTwoContainerChangeParentIndependedOnOrder(array $cmdmap, string $dataset): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeWithCopyTwoContainerChangeParentIndependedOnOrder.csv');
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeWithCopyTwoContainerChangeParentIndependedOnOrder' . $dataset . 'Result.csv');
    }

    #[Test]
    public function localizeElementAfterAlreadyLocalizedContainerIsSortedAfterContainer(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Localize/localize_element_after_already_localized_container.csv');
        $cmdmap = [
            'tt_content' => [3 => ['localize' => 1]],
        ];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        if ((new Typo3Version())->getMajorVersion() < 14) {
            self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LegacyLocalizeElementAfterAlreadyLocalizedContainerIsSortedAfterContainerResult.csv');
        } else {
            self::assertCSVDataSet(__DIR__ . '/Fixtures/Localize/LocalizeElementAfterAlreadyLocalizedContainerIsSortedAfterContainerResult.csv');
        }
    }
}
