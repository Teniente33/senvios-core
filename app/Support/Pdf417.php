<?php

namespace App\Support;

use Com\Tecnick\Barcode\Barcode;

class Pdf417
{
    /**
     * Genera un código PDF417 en SVG (data URI) para incrustarlo en HTML o PDF.
     */
    public static function dataUri(string $code, int $scale = 2): string
    {
        $barcode = new Barcode();
        $svg = $barcode->getBarcodeObj('PDF417', $code, -$scale, -$scale, 'black')->getSvgCode();

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
