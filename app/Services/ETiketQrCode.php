<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class ETiketQrCode
{
    private Writer $writer;

    public function __construct()
    {
        $this->writer = new Writer(
            new ImageRenderer(
                new RendererStyle(250),
                new SvgImageBackEnd()
            )
        );
    }

    public function render(string $token): string
    {
        return $this->writer->writeString($token);
    }
}
