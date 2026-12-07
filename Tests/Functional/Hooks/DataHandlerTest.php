<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with TYPO3 source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

namespace Causal\Staffdirectory\Tests\Functional\Hooks;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Functional test cases for the DataHandler hook of the extension.
 */
class DataHandlerTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extensionmanager'];

    protected array $testExtensionsToLoad = [
        'sjbr/static-info-tables',
        'causal/staffdirectory',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/../Fixtures/backend_user.csv');
        $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($GLOBALS['BE_USER']);
    }

    #[Test]
    public function newPersonGetsNameUsernameAndPathSegmentGenerated(): void
    {
        $record = $this->createPerson([
            'title' => 'Dr',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'telephone' => '+41 22 700 00 00',
        ]);

        self::assertSame('Dr Jane Doe', $record['name']);
        self::assertSame('dr.jane.doe', $record['username']);
        self::assertNotSame('', $record['password']);
        self::assertSame('022 700 00 00', $record['telephone']);
        self::assertStringContainsString('jane-doe', (string)$record['path_segment']);
    }

    #[Test]
    public function otherTablesAreNotTouched(): void
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start(['pages' => ['NEW1' => ['pid' => 0, 'title' => 'Some page']]], []);
        $dataHandler->process_datamap();

        self::assertSame([], $dataHandler->errorLog);
    }

    /**
     * @param array<string, mixed> $fields
     * @return array<string, mixed>
     */
    private function createPerson(array $fields): array
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([
            'fe_users' => [
                'NEW1' => array_merge([
                    'pid' => 1,
                    'tx_extbase_type' => 'tx_staffdirectory',
                ], $fields),
            ],
        ], []);
        $dataHandler->process_datamap();

        self::assertSame([], $dataHandler->errorLog);
        $uid = $dataHandler->substNEWwithIDs['NEW1'];

        return $this->getConnectionPool()
            ->getConnectionForTable('fe_users')
            ->select(['*'], 'fe_users', ['uid' => $uid])
            ->fetchAssociative();
    }
}
