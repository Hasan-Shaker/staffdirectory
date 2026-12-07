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

namespace Causal\Staffdirectory\Tests\Functional\Backend;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Form\Container\FormWrapContainer;
use TYPO3\CMS\Backend\Form\FormDataCompiler;
use TYPO3\CMS\Backend\Form\FormDataGroup\TcaDatabaseRecord;
use TYPO3\CMS\Backend\Form\NodeFactory;
use TYPO3\CMS\Backend\Routing\Route;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Functional test cases for the XCLASS of \TYPO3\CMS\Backend\Form\Container\InlineRecordContainer
 * (one variant per TYPO3 version), rendering the actual FormEngine.
 */
class InlineRecordContainerTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['extensionmanager'];

    protected array $testExtensionsToLoad = [
        'sjbr/static-info-tables',
        'causal/staffdirectory',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/../Fixtures/inline_members.csv');
        $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($GLOBALS['BE_USER']);
    }

    #[Test]
    public function memberReferencingADisabledPersonIsHighlighted(): void
    {
        $html = $this->renderOrganizationForm();

        // Member 1 references the disabled person
        self::assertStringContainsString('background-color:#ff6265', $this->getMemberHtml($html, 1));
    }

    #[Test]
    public function memberReferencingAnActivePersonIsNotHighlighted(): void
    {
        $html = $this->renderOrganizationForm();

        // Member 2 references an active person
        self::assertStringNotContainsString('#ff6265', $this->getMemberHtml($html, 2));
    }

    private function renderOrganizationForm(): string
    {
        $request = new ServerRequest('https://example.com/typo3/record/edit');
        $request = $request
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE)
            ->withAttribute('route', new Route('/record/edit', ['packageName' => 'typo3/cms-backend']))
            ->withAttribute('normalizedParams', NormalizedParams::createFromRequest($request));
        $GLOBALS['TYPO3_REQUEST'] = $request;

        $formDataCompiler = GeneralUtility::makeInstance(FormDataCompiler::class);
        $formData = $formDataCompiler->compile(
            [
                'request' => $request,
                'tableName' => 'tx_staffdirectory_domain_model_organization',
                'vanillaUid' => 1,
                'command' => 'edit',
            ],
            GeneralUtility::makeInstance(TcaDatabaseRecord::class)
        );
        // OuterWrapContainer has been deprecated in TYPO3 v14.2
        $formData['renderType'] = class_exists(FormWrapContainer::class) ? 'formWrapContainer' : 'outerWrapContainer';

        $result = GeneralUtility::makeInstance(NodeFactory::class)->create($formData)->render();

        return (string)$result['html'];
    }

    /**
     * Returns the HTML of an inline member, from the start of its container to the beginning of its body.
     */
    private function getMemberHtml(string $html, int $uid): string
    {
        $start = strpos($html, 'tx_staffdirectory_domain_model_member-' . $uid . '_div');
        self::assertNotFalse($start, 'Inline member ' . $uid . ' is not rendered');

        return substr($html, $start, 1500);
    }
}
