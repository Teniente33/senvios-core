<?php

namespace App\Support;

use Com\Tecnick\Barcode\Barcode;

class Code128
{
    /**
     * Genera un código de barras 1D Code 128 en SVG (data URI).
     */
    public static function dataUri(string $code, int $height = 20, int $scale = 2): string
    {
        $barcode = new Barcode();
        $svg = $barcode->getBarcodeObj('C128', $code, -$scale, -$height, 'black')->getSvgCode();

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
