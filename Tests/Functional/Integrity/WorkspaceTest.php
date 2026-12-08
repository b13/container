<?php

declare(strict_types=1);

namespace B13\Container\Tests\Functional\Integrity;

/*
 * This file is part of TYPO3 CMS-based extension "container" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\Container\Integrity\Error\WrongPidError;
use B13\Container\Integrity\Integrity;
use B13\Container\Tests\Functional\Datahandler\AbstractDatahandler;
use B13\Container\Updates\ContainerDeleteChildrenWithWrongPid;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\WorkspaceAspect;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class WorkspaceTest extends AbstractDatahandler
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/setup.csv');
        $this->backendUser->setWorkspace(1);
        $this->get(Context::class)->setAspect('workspace', new WorkspaceAspect(1));
    }

    public static function movedContainerDataProvider(): \Generator
    {
        yield 'container with child' => ['container.csv'];
        yield 'nested container' => ['nested_container.csv'];
        yield 'container in free mode' => ['container_free_mode.csv'];
    }

    /**
     * @test
     * @dataProvider movedContainerDataProvider
     */
    public function containerMovedToOtherPageInWorkspaceCreatesNoError(string $fixture): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/' . $fixture);
        $cmdmap = ['tt_content' => [1 => ['move' => 2]]];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertSame([], $this->dataHandler->errorLog);

        $res = $this->get(Integrity::class)->run();

        $messages = array_map(static fn ($error) => $error->getErrorMessage(), $res['errors']);
        self::assertSame([], $messages);
    }

    /**
     * @test
     */
    public function containerMovedAfterChildIsDeletedInWorkspaceCreatesNoError(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/container.csv');
        $this->dataHandler->start([], ['tt_content' => [2 => ['delete' => 1]]], $this->backendUser);
        $this->dataHandler->process_cmdmap();
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([], ['tt_content' => [1 => ['move' => 2]]], $this->backendUser);
        $dataHandler->process_cmdmap();
        self::assertSame([], array_merge($this->dataHandler->errorLog, $dataHandler->errorLog));

        self::assertSame([], $this->get(Integrity::class)->run()['errors']);
    }

    /**
     * @test
     */
    public function containerMovedAfterChildIsChangedInWorkspaceCreatesNoError(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/container.csv');
        $this->dataHandler->start(['tt_content' => [2 => ['header' => 'child changed']]], [], $this->backendUser);
        $this->dataHandler->process_datamap();
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([], ['tt_content' => [1 => ['move' => 2]]], $this->backendUser);
        $dataHandler->process_cmdmap();
        self::assertSame([], array_merge($this->dataHandler->errorLog, $dataHandler->errorLog));

        self::assertSame([], $this->get(Integrity::class)->run()['errors']);
    }

    public static function wrongPidInWorkspaceDataProvider(): \Generator
    {
        yield 'container is not moved' => ['child_on_other_page_than_container.csv', 1];
        yield 'container is moved in other workspace' => ['container_moved_in_other_workspace.csv', 1];
        yield 'container is moved without child' => ['container_moved_without_child.csv', 4];
    }

    /**
     * @test
     * @dataProvider wrongPidInWorkspaceDataProvider
     */
    public function childInWorkspaceOnOtherPageThanContainerCreatesWrongPidError(string $fixture, int $expectedContainerUid): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/' . $fixture);

        $res = $this->get(Integrity::class)->run();

        self::assertCount(1, $res['errors']);
        self::assertInstanceOf(WrongPidError::class, $res['errors'][0]);
        self::assertSame(3, $res['errors'][0]->getChildRecord()['uid']);
        self::assertSame($expectedContainerUid, $res['errors'][0]->getContainerRecord()['uid']);
    }

    /**
     * @test
     */
    public function containerMovedToOtherPageInWorkspaceDoesNotRequireUpgradeWizard(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Workspace/container.csv');
        $cmdmap = ['tt_content' => [1 => ['move' => 2]]];
        $this->dataHandler->start([], $cmdmap, $this->backendUser);
        $this->dataHandler->process_cmdmap();
        self::assertSame([], $this->dataHandler->errorLog);

        self::assertFalse($this->get(ContainerDeleteChildrenWithWrongPid::class)->updateNecessary());
    }
}
