<?php

declare(strict_types=1);

namespace B13\Container\Hooks\Datahandler;

/*
 * This file is part of TYPO3 CMS-based extension "container" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\Container\Domain\Factory\ContainerFactory;
use B13\Container\Domain\Factory\Database;
use B13\Container\Domain\Factory\Exception;
use B13\Container\Domain\Service\ContainerService;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\MathUtility;

#[Autoconfigure(public: true)]
class CommandMapPostProcessingHook
{
    public function __construct(protected ContainerFactory $containerFactory, protected ContainerService $containerService, protected Database $database)
    {
    }

    public function processCmdmap_postProcess(string $command, string $table, $id, $value, DataHandler $dataHandler, $pasteUpdate, $pasteDatamap): void
    {
        if (!MathUtility::canBeInterpretedAsInteger($id) || (int)$id === 0) {
            return;
        }
        $id = (int)$id;
        if ($table === 'tt_content' && $command === 'copy' && !empty($pasteDatamap['tt_content'])) {
            $this->copyOrMoveChildren($id, (int)$value, (int)$dataHandler->copyMappingArray['tt_content'][$id], 'copy', $dataHandler);
        } elseif ($table === 'tt_content' && $command === 'move') {
            $this->copyOrMoveChildren($id, (int)$value, $id, 'move', $dataHandler);
        } elseif ($table === 'tt_content' && $command === 'localize') {
            $this->localizeChildren($id, (int)$value, $command, $dataHandler);
        } elseif ($table === 'tt_content' && $command === 'copyToLanguage') {
            $this->moveCopyBehindPreviousContainer($id, $dataHandler);
            $this->copyToLanguageChildren($id, (int)$value, $command, $dataHandler);
        }
    }

    protected function copyToLanguageChildren(int $uid, int $language, string $command, DataHandler $dataHandler): void
    {
        try {
            $container = $this->containerFactory->buildContainer($uid);
            $last = $dataHandler->copyMappingArray['tt_content'][$uid] ?? null;
            if ($last === null) {
                // container was not copied (e.g. a translation already exists), so there is nothing to attach children to
                return;
            }
            $containerId = $last;
            $children = $container->getChildRecords();
            foreach ($children as $record) {
                $cmd = ['tt_content' => [$record['uid'] => [$command => $language]]];
                $localDataHandler = GeneralUtility::makeInstance(DataHandler::class);
                $localDataHandler->enableLogging = $dataHandler->enableLogging;
                $localDataHandler->start([], $cmd, $dataHandler->BE_USER);
                $localDataHandler->process_cmdmap();
                $newId = $localDataHandler->copyMappingArray['tt_content'][$record['uid']] ?? null;
                if ($newId === null) {
                    continue;
                }
                $this->keepHiddenState($newId, $record, $dataHandler);
                $cmd = ['tt_content' => [$newId=> [
                    'move' => [
                        'target' => -$last,
                        'action' => 'paste',
                        'update' => [
                            'tx_container_parent' => $containerId,
                            'colPos' => (int)$record['colPos'],
                        ],
                    ],
                ]]];
                $localDataHandler = GeneralUtility::makeInstance(DataHandler::class);
                $localDataHandler->enableLogging = $dataHandler->enableLogging;
                $localDataHandler->start([], $cmd, $dataHandler->BE_USER);
                $localDataHandler->process_cmdmap();
                $last = $newId;
            }
        } catch (Exception $e) {
            // nothing todo
        }
    }

    /**
     * The core places a copy behind the translation of its previous record. It does not know about
     * containers, so if that record is a container, the copy ends up in front of the container's children.
     */
    protected function moveCopyBehindPreviousContainer(int $uid, DataHandler $dataHandler): void
    {
        $copyUid = (int)($dataHandler->copyMappingArray['tt_content'][$uid] ?? 0);
        $source = $this->database->fetchOneRecord($uid);
        $copy = $this->database->fetchOneRecord($copyUid);
        // children of a container are placed by copyToLanguageChildren() of their container
        if ($copy === null || (int)($source['tx_container_parent'] ?? 0) > 0) {
            return;
        }
        $previousRecord = $this->database->fetchPreviousRecordByPid((int)$copy['pid'], (int)$copy['sorting']);
        if ($previousRecord === null) {
            return;
        }
        try {
            $container = $this->containerFactory->buildContainer((int)$previousRecord['uid']);
        } catch (Exception $e) {
            return;
        }
        if ($container->getChildRecords() === []) {
            return;
        }
        // colPos is required in the update array, otherwise content restriction hooks
        // (EXT:content_defender, EXT:container) cast the command value to int and use 1 as page uid
        $cmd = ['tt_content' => [$copyUid => [
            'move' => [
                'target' => $this->containerService->getAfterContainerElementTarget($container),
                'action' => 'paste',
                'update' => [
                    'colPos' => (int)$copy['colPos'],
                ],
            ],
        ]]];
        $localDataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $localDataHandler->enableLogging = $dataHandler->enableLogging;
        $localDataHandler->start([], $cmd, $dataHandler->BE_USER);
        $localDataHandler->process_cmdmap();
    }

    protected function localizeChildren(int $uid, int $language, string $command, DataHandler $dataHandler): void
    {
        try {
            $container = $this->containerFactory->buildContainer($uid);
            $children = $container->getChildRecords();
            foreach ($children as $record) {
                $cmd = ['tt_content' => [$record['uid'] => [$command => $language]]];
                $localDataHandler = GeneralUtility::makeInstance(DataHandler::class);
                $localDataHandler->enableLogging = $dataHandler->enableLogging;
                $localDataHandler->start([], $cmd, $dataHandler->BE_USER);
                $localDataHandler->process_cmdmap();
                $newId = $localDataHandler->copyMappingArray['tt_content'][$record['uid']] ?? null;
                if ($newId !== null) {
                    $this->keepHiddenState($newId, $record, $dataHandler);
                }
            }
        } catch (Exception $e) {
            // nothing todo
        }
    }

    /**
     * Localize/copyToLanguage always hide the new record unless the source was already hidden
     * (TcaSchemaCapability::HideRecordsAtCopy), losing the original per-child visibility. Restore it explicitly,
     * since neither 'localize' nor 'copyToLanguage' cmdmap commands support an 'update' override array.
     */
    protected function keepHiddenState(int $newId, array $record, DataHandler $dataHandler): void
    {
        $hiddenStateDataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $hiddenStateDataHandler->enableLogging = $dataHandler->enableLogging;
        $hiddenStateDataHandler->start(['tt_content' => [$newId => ['hidden' => (int)$record['hidden']]]], [], $dataHandler->BE_USER);
        $hiddenStateDataHandler->process_datamap();
    }

    protected function copyOrMoveChildren(int $origUid, int $newId, int $containerId, string $command, DataHandler $dataHandler): void
    {
        try {
            // when moving or copy a container into other language the other language is returned
            $container = $this->containerFactory->buildContainer($origUid);
            (GeneralUtility::makeInstance(DatahandlerProcess::class))->startContainerProcess($origUid);
            (GeneralUtility::makeInstance(DatahandlerProcess::class))->lockContentElementRestrictions();
            $allChildren = $container->getChildRecords();
            $targetLanguage = $dataHandler->cmdmap['tt_content'][$origUid][$command]['update']['sys_language_uid'] ?? null;
            // the loop below chains every child after the previously handled one as soon as the
            // language changes, in that case the original order has to be kept
            $chainAfterPrevious = $targetLanguage !== null
                && isset($allChildren[0])
                && (int)$targetLanguage !== (int)$allChildren[0]['sys_language_uid'];
            $children = [];
            $colPosVals = $container->getChildrenColPos();
            foreach ($colPosVals as $colPos) {
                $childrenByColPos = $container->getChildrenByColPos($colPos);
                if (!$chainAfterPrevious) {
                    // every child is pasted on the same target, which is resolved to the top of
                    // the container column, so the reversed order restores the original order
                    $childrenByColPos = array_reverse($childrenByColPos);
                }
                foreach ($childrenByColPos as $child) {
                    $children[] = $child;
                }
            }
            if ($newId < 0) {
                $previousRecord = BackendUtility::getRecord('tt_content', abs($newId), 'pid');
                $target = (int)$previousRecord['pid'];
            } else {
                $target = $newId;
            }
            foreach ($children as $record) {
                $cmd = [
                    'tt_content' => [
                        $record['uid'] => [
                            $command => [
                                'action' => 'paste',
                                'target' => $target,
                                'update' => [
                                    'tx_container_parent' => $containerId,
                                    'colPos' => $record['colPos'],
                                    // keep the original hidden state instead of DataHandler's hideAtCopy default
                                    'hidden' => (int)$record['hidden'],
                                ],
                            ],
                        ],
                    ],
                ];
                $origCmdMap = $dataHandler->cmdmap;
                if (isset($origCmdMap['tt_content'][$origUid][$command]['update']['sys_language_uid'])) {
                    $cmd['tt_content'][$record['uid']][$command]['update']['sys_language_uid'] = $origCmdMap['tt_content'][$origUid][$command]['update']['sys_language_uid'];
                }
                $localDataHandler = GeneralUtility::makeInstance(DataHandler::class);
                $localDataHandler->enableLogging = $dataHandler->enableLogging;
                $localDataHandler->start([], $cmd, $dataHandler->BE_USER);
                $localDataHandler->process_cmdmap();
                if (!isset($origCmdMap['tt_content'][$origUid][$command]['update']['sys_language_uid'])) {
                    continue;
                }
                if ((int)$origCmdMap['tt_content'][$origUid][$command]['update']['sys_language_uid'] === $record['sys_language_uid']) {
                    continue;
                }
                $target = -$record['uid'];
                // copy case
                $newId = $localDataHandler->copyMappingArray['tt_content'][$record['uid']] ?? null;
                if ($newId !== null) {
                    $target = -$newId;
                }
            }
            (GeneralUtility::makeInstance(DatahandlerProcess::class))->endContainerProcess($origUid);
            (GeneralUtility::makeInstance(DatahandlerProcess::class))->unlockContentElementRestrictions();
        } catch (Exception $e) {
            // nothing todo
        }
    }
}
