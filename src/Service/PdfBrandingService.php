<?php

declare(strict_types=1);

namespace App\Service;

/** Adds the configured brand image to newly generated PDF content. */
final class PdfBrandingService
{
    public function __construct(
        private readonly string $logoPath,
        private readonly string $altText,
    ) {
    }

    /**
     * Embed a locally configured PNG before document content without an HTTP request.
     * An empty or unavailable path leaves the document unchanged.
     */
    public function addLogo(string $html): string
    {
        if (str_contains($html, 'data-pdf-brand-logo') || '' === $this->logoPath || !is_readable($this->logoPath)) {
            return $html;
        }

        $bytes = file_get_contents($this->logoPath);
        if (false === $bytes || !str_starts_with($bytes, "\x89PNG\r\n\x1a\n")) {
            return $html;
        }

        $logo = '<div data-pdf-brand-logo="1" style="margin:0 0 6mm 0;text-align:left;">'
            .'<img src="data:image/png;base64,'.base64_encode($bytes).'" alt="'.htmlspecialchars($this->altText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'" style="width:22mm;height:auto;" />'
            .'</div>';

        // Complete templates put branding inside body; fragments retain leading CSS.
        if (preg_match('/<body\b[^>]*>/i', $html, $body, PREG_OFFSET_CAPTURE)) {
            $position = $body[0][1] + strlen($body[0][0]);
            return substr_replace($html, $logo, $position, 0);
        }
        if (preg_match('/\A\s*(?:<style\b[^>]*>.*?<\/style\s*>\s*)+/is', $html, $styles)) {
            return substr_replace($html, $logo, strlen($styles[0]), 0);
        }

        return $logo.$html;
    }
}
