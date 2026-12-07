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

namespace Causal\Staffdirectory\Tests\Unit\Controller;

use Causal\Staffdirectory\Controller\PluginController;
use Causal\Staffdirectory\Domain\Model\Person;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Unit test cases for class \Causal\Staffdirectory\Controller\PluginController.
 */
class PluginControllerTest extends UnitTestCase
{
    #[Test]
    public function pageCacheIsTaggedWithThePersonThroughTheCacheDataCollector(): void
    {
        if (!class_exists(CacheDataCollector::class)) {
            self::markTestSkipped('The cache data collector is available as of TYPO3 v13.3.');
        }

        $collector = new CacheDataCollector();
        $request = (new ServerRequest('https://example.com/'))->withAttribute('frontend.cache.collector', $collector);
        $person = new Person();
        $person->_setProperty('uid', 123);

        $this->addCacheTagsForPerson($request, $person);

        $tags = array_map(static fn($tag): string => $tag->name, $collector->getCacheTags());
        self::assertSame(['tx_staffdirectory_person_123'], $tags);
    }

    #[Test]
    public function missingPersonDoesNotTagTheCache(): void
    {
        if (!class_exists(CacheDataCollector::class)) {
            self::markTestSkipped('The cache data collector is available as of TYPO3 v13.3.');
        }

        $collector = new CacheDataCollector();
        $request = (new ServerRequest('https://example.com/'))->withAttribute('frontend.cache.collector', $collector);

        $this->addCacheTagsForPerson($request, null);

        self::assertSame([], $collector->getCacheTags());
    }

    private function addCacheTagsForPerson(ServerRequest $serverRequest, ?Person $person): void
    {
        $controller = (new \ReflectionClass(PluginController::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty($controller, 'request'))->setValue($controller, new Request($serverRequest->withAttribute('extbase', new ExtbaseRequestParameters())));

        (new \ReflectionMethod($controller, 'addCacheTagsForPerson'))->invoke($controller, $person);
    }
}
