<?php

namespace App\Responses;

use Framework\Http\Responses\Response;

class DokumentResponse extends Response
{
    public function __construct(
        private readonly string $name,
        private readonly string $mimeType,
        private readonly string $content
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

        $encodedName = rawurlencode($this->name);

        header('Content-Type: ' . $this->mimeType);
        header("Content-Disposition: attachment; filename=\"dokument.$extension\"; filename*=UTF-8''$encodedName");
        header('Content-Length: ' . strlen($this->content));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');

        echo $this->content;
    }
}
