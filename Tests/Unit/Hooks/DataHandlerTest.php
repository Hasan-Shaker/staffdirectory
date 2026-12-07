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

namespace Causal\Staffdirectory\Tests\Unit\Hooks;

use Causal\Staffdirectory\Hooks\DataHandler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Unit test cases for class \Causal\Staffdirectory\Hooks\DataHandler.
 */
class DataHandlerTest extends UnitTestCase
{
    /**
     * @param array<string, mixed> $record
     * @param array<string, mixed> $fieldArray
     * @param array<string, mixed> $expected
     */
    #[Test]
    #[DataProvider('phoneNumberProvider')]
    public function phoneNumbersAreCleanedUp(array $record, array $fieldArray, array $expected): void
    {
        $method = new \ReflectionMethod(DataHandler::class, 'cleanupPhoneNumbers');
        $subject = new DataHandler();

        $method->invokeArgs($subject, [$record, &$fieldArray]);

        self::assertSame($expected, $fieldArray);
    }

    public static function phoneNumberProvider(): array
    {
        return [
            'Swiss number is formatted nationally' => [
                [],
                ['telephone' => '+41 79 123 45 67'],
                ['telephone' => '079 123 45 67'],
            ],
            'Swiss is the default country' => [
                [],
                ['telephone' => '0227 000 000'],
                ['telephone' => '022 700 00 00'],
            ],
            'country of the record is used to interpret the number' => [
                ['country' => 'FR'],
                ['telephone' => '01 23 45 67 89'],
                ['telephone' => '01 23 45 67 89'],
            ],
            'country being edited takes precedence over the record' => [
                ['country' => 'FR'],
                ['country' => 'CH', 'telephone' => '0227 000 000'],
                ['country' => 'CH', 'telephone' => '022 700 00 00'],
            ],
            'invalid number is cleared' => [
                [],
                ['telephone' => '123'],
                ['telephone' => ''],
            ],
            'mobile phone is cleaned as well' => [
                [],
                ['tx_staffdirectory_mobilephone' => '0041791234567'],
                ['tx_staffdirectory_mobilephone' => '079 123 45 67'],
            ],
            'value taken from the record is cleaned too' => [
                ['telephone' => '+41791234567'],
                ['title' => 'Dr'],
                ['title' => 'Dr', 'telephone' => '079 123 45 67'],
            ],
            'empty values are left alone' => [
                [],
                ['telephone' => ''],
                ['telephone' => ''],
            ],
        ];
    }
}
