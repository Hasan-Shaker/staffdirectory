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

namespace Causal\Staffdirectory\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Functional test cases for the TCA of organizations, as resolved by the TYPO3 version in use.
 */
class OrganizationTcaTest extends FunctionalTestCase
{
    private const TABLE = 'tx_staffdirectory_domain_model_organization';

    protected array $coreExtensionsToLoad = ['extensionmanager'];

    protected array $testExtensionsToLoad = [
        'sjbr/static-info-tables',
        'causal/staffdirectory',
    ];

    #[Test]
    public function onlyTheNamesAreSearchable(): void
    {
        $tca = $GLOBALS['TCA'][self::TABLE];

        if ((new Typo3Version())->getMajorVersion() >= 14) {
            self::assertArrayNotHasKey('searchFields', $tca['ctrl']);
            self::assertFalse($tca['columns']['path_segment']['config']['searchable']);
            self::assertFalse($tca['columns']['description']['config']['searchable']);
            self::assertArrayNotHasKey('searchable', $tca['columns']['long_name']['config']);
            self::assertArrayNotHasKey('searchable', $tca['columns']['short_name']['config']);
        } else {
            self::assertSame('long_name, short_name', $tca['ctrl']['searchFields']);
        }
    }

    #[Test]
    public function translationsCanPointToTheirOriginalRecord(): void
    {
        $column = $GLOBALS['TCA'][self::TABLE]['columns']['l10n_parent'] ?? null;

        self::assertIsArray($column);
        self::assertSame('FIELD:sys_language_uid:>:0', $column['displayCond']);
        if ((new Typo3Version())->getMajorVersion() >= 14) {
            // Column created by TYPO3 itself, the former label has been deprecated
            self::assertSame('core.db.general:l18n_parent', $column['label']);
        }
    }
}
