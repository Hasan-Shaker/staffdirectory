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

namespace Causal\Staffdirectory\Tests\Functional\ViewHelpers;

use Causal\Staffdirectory\Domain\Model\Person;
use Causal\Staffdirectory\Domain\Repository\OrganizationRepository;
use Causal\Staffdirectory\ViewHelpers\Person\MembershipViewHelper;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Functional test cases for class \Causal\Staffdirectory\ViewHelpers\Person\MembershipViewHelper.
 */
class MembershipViewHelperTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extensionmanager'];

    protected array $testExtensionsToLoad = [
        'sjbr/static-info-tables',
        'causal/staffdirectory',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/../Fixtures/membership.csv');
    }

    #[Test]
    public function membershipsAreSortedByOrganizationNameAndExposeThePositionFunction(): void
    {
        $membership = $this->getMembership(1);

        self::assertCount(2, $membership);
        self::assertSame('Accounting', $membership[0]['organization']->getLongName());
        self::assertSame('Head accountant', $membership[0]['positionFunction']);
        self::assertSame('Management', $membership[1]['organization']->getLongName());
        self::assertSame('Director', $membership[1]['positionFunction']);
    }

    #[Test]
    public function personWithoutMembershipHasNoEntries(): void
    {
        self::assertSame([], $this->getMembership(2));
    }

    #[Test]
    public function linksPointToPagesDisplayingTheOrganizationOrOneOfItsParents(): void
    {
        $membership = $this->getMembership(1);

        // Accounting (uid 2) is a child of Management (uid 1), displayed by the plugin on page 11
        self::assertSame(11, $membership[0]['links'][11]['pageUid']);
        self::assertSame('Management team', $membership[0]['links'][11]['title']);
        // Management itself is displayed on the same page
        self::assertSame(11, $membership[1]['links'][11]['pageUid']);
        // Page 13 displays an unrelated organization and must never be linked
        foreach ($membership as $entry) {
            self::assertArrayNotHasKey(13, $entry['links']);
        }
    }

    #[Test]
    public function pagesSelectingThePersonDirectlyAreLinked(): void
    {
        foreach ($this->getMembership(1) as $entry) {
            self::assertSame(['pageUid' => 12, 'title' => 'Selected persons'], $entry['links'][12]);
        }
    }

    /**
     * @return list<array{positionFunction: string, organization: mixed, links: array<int, mixed>}>
     */
    private function getMembership(int $personUid): array
    {
        $person = new Person();
        $person->_setProperty('uid', $personUid);
        $viewHelper = new MembershipViewHelper($this->get(OrganizationRepository::class));

        return (new \ReflectionMethod($viewHelper, 'getMembership'))->invoke($viewHelper, $person);
    }
}
