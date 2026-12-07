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

namespace Causal\Staffdirectory\Tests\Unit\Domain\Model;

use Causal\Staffdirectory\Domain\Model\Organization;
use Causal\Staffdirectory\Domain\Model\Person;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Unit test cases for the domain models.
 */
class ModelTest extends UnitTestCase
{
    #[Test]
    public function personHasEmptyImageStorageByDefault(): void
    {
        $person = new Person();

        self::assertInstanceOf(ObjectStorage::class, $person->getImage());
        self::assertCount(0, $person->getImage());
    }

    #[Test]
    public function personImageStorageIsRestoredWhenObjectIsReconstituted(): void
    {
        // Extbase does not call the constructor when fetching an entity from the database
        $person = (new \ReflectionClass(Person::class))->newInstanceWithoutConstructor();
        $property = new \ReflectionProperty(Person::class, 'image');
        $property->setValue($person, null);

        $person->initializeObject();

        self::assertInstanceOf(ObjectStorage::class, $person->getImage());
    }

    #[Test]
    public function organizationHasEmptyMembersByDefault(): void
    {
        $organization = new Organization();

        self::assertCount(0, $organization->getMembers());
        self::assertSame([], $organization->getSuborganizations());
    }

    #[Test]
    public function organizationReturnsAlreadyResolvedSuborganizationsWithoutQueryingTheRepository(): void
    {
        $organization = new Organization();
        $child = new Organization();
        (new \ReflectionProperty(Organization::class, 'suborganizationsArray'))->setValue($organization, [$child]);
        (new \ReflectionProperty(Organization::class, 'children'))->setValue($organization, '1,2');

        self::assertSame([$child], $organization->getSuborganizations());
    }
}
