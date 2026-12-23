<?php

namespace App\Support;

use Com\Tecnick\Barcode\Barcode;

class QrCode
{
    /**
     * Genera un código QR en SVG (data URI) para incrustarlo en HTML o PDF.
     */
    public static function dataUri(string $code, int $scale = 3): string
    {
        $barcode = new Barcode();
        $svg = $barcode->getBarcodeObj('QRCODE', $code, -$scale, -$scale, 'black')->getSvgCode();

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
