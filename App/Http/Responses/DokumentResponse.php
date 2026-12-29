<?php

namespace App\Http\Responses;

use Framework\Http\Responses\Response;

class DokumentResponse extends Response
{
    public function __construct(
        private string $name,
        private string $mimeType,
        private string $content
    ) {
    }

    protected function generate(): void
    {
        $extension = match ($this->mimeType) {
            'application/pdf' => 'pdf',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            default => 'bin'
        };

        header('Content-Type: ' . $this->mimeType);
        header('Content-Disposition: attachment; filename="dokument.' . $extension
            . '"; filename*=UTF-8\'\'' . rawurlencode($this->name));
        header('Content-Length: ' . strlen($this->content));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        echo $this->content;
    }
}
