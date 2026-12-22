<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Service\PdfBrandingService;
use PHPUnit\Framework\TestCase;

/** Checks how the configured logo is inserted into PDF template HTML. */
final class PdfBrandingServiceTest extends TestCase
{
    public function testLogoIsEmbeddedInsideTheBodyOfAFullDocument(): void
    {
        $service = $this->service();
        $result = $service->addLogo('<html><head><title>Invoice</title></head><body class="invoice"><h1>Invoice</h1></body></html>');

        self::assertStringContainsString('<body class="invoice"><div data-pdf-brand-logo="1"', $result);
        self::assertStringContainsString('src="data:image/png;base64,', $result);
        self::assertStringContainsString('alt="Lanka IOC"', $result);
        self::assertStringContainsString('<h1>Invoice</h1>', $result);
        self::assertSame($result, $service->addLogo($result));
    }

    public function testLogoFollowsLeadingStylesInAnHtmlFragment(): void
    {
        $result = $this->service()->addLogo('<style>p { color: red; }</style><p>Report</p>');

        self::assertStringStartsWith('<style>p { color: red; }</style><div data-pdf-brand-logo="1"', $result);
        self::assertStringEndsWith('<p>Report</p>', $result);
    }

    public function testUnavailableLogoLeavesContentIntact(): void
    {
        $html = '<p>Report</p>';
        self::assertSame($html, (new PdfBrandingService('/missing/logo.png', 'Logo'))->addLogo($html));
    }

    private function service(): PdfBrandingService
    {
        return new PdfBrandingService(dirname(__DIR__, 2).'/public/img/lanka-ioc-logo.png', 'Lanka IOC');
    }
}
