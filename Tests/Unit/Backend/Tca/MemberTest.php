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

namespace Causal\Staffdirectory\Tests\Unit\Backend\Tca;

use Causal\Staffdirectory\Backend\Tca\Member;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Unit test cases for class \Causal\Staffdirectory\Backend\Tca\Member.
 */
class MemberTest extends UnitTestCase
{
    #[Test]
    public function memberReferencingADisabledPersonIsHighlighted(): void
    {
        $params = ['row' => ['feuser_id' => [['row' => ['disable' => 1]]]]];

        (new Member())->getIrreHeaderStyle($params);

        self::assertSame('background-color:#ff6265', $params['style']);
    }

    #[Test]
    public function memberReferencingAnActivePersonIsNotStyled(): void
    {
        $params = ['row' => ['feuser_id' => [['row' => ['disable' => 0]]]]];

        (new Member())->getIrreHeaderStyle($params);

        self::assertArrayNotHasKey('style', $params);
    }

    #[Test]
    public function memberWithoutPersonIsNotStyled(): void
    {
        $params = ['row' => ['feuser_id' => []]];

        (new Member())->getIrreHeaderStyle($params);

        self::assertArrayNotHasKey('style', $params);
    }
}
