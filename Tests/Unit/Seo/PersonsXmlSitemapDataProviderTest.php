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

namespace Causal\Staffdirectory\Tests\Unit\Seo;

use Causal\Staffdirectory\Seo\PersonsXmlSitemapDataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Frontend\Page\PageInformation;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Unit test cases for class \Causal\Staffdirectory\Seo\PersonsXmlSitemapDataProvider.
 */
class PersonsXmlSitemapDataProviderTest extends UnitTestCase
{
    #[Test]
    public function currentPageIsTheResolvedPageOfTheRequest(): void
    {
        if (!class_exists(PageInformation::class)) {
            self::markTestSkipped('Page information is available as of TYPO3 v13.');
        }

        $pageInformation = new PageInformation();
        $pageInformation->setId(42);
        $request = (new ServerRequest('https://example.com/'))
            ->withAttribute('frontend.page.information', $pageInformation)
            // The requested page may differ from the resolved one (shortcuts, mount points)
            ->withAttribute('routing', new \stdClass());

        self::assertSame(42, $this->getCurrentPageId($request));
    }

    #[Test]
    public function currentPageIsTakenFromFrontendControllerWhenPageInformationIsNotAvailable(): void
    {
        if (class_exists(PageInformation::class)) {
            self::markTestSkipped('Specific to TYPO3 v12.');
        }

        $controller = new \stdClass();
        $controller->id = '17';
        $request = (new ServerRequest('https://example.com/'))->withAttribute('frontend.controller', $controller);

        self::assertSame(17, $this->getCurrentPageId($request));
    }

    private function getCurrentPageId(ServerRequest $request): int
    {
        $subject = (new \ReflectionClass(PersonsXmlSitemapDataProvider::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty($subject, 'request'))->setValue($subject, $request);

        return (new \ReflectionMethod($subject, 'getCurrentPageId'))->invoke($subject);
    }
}
