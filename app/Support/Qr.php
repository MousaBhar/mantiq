<?php

namespace App\Support;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class Qr
{
    /** Render a QR code as an inline SVG string (no GD / Imagick needed). */
    public static function svg(string $text, int $size = 160, int $margin = 1): string
    {
        $renderer = new ImageRenderer(new RendererStyle($size, $margin), new SvgImageBackEnd());

        $svg = (new Writer($renderer))->writeString($text);

        // strip the XML prolog so it can be inlined in HTML
        return trim(preg_replace('/^<\?xml[^>]*\?>\s*/', '', $svg));
    }
}
