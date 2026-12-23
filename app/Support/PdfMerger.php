<?php

namespace App\Support;

/**
 * Une varios PDF (salida de DomPDF con tabla xref clásica) en un solo archivo.
 * Cada documento conserva su propio tamaño de página.
 */
class PdfMerger
{
    public static function merge(array $pdfs): string
    {
        $objects = [];      // newId => raw object (sin "N 0 obj")
        $nextId = 1;
        $docInfos = [];

        foreach ($pdfs as $pdf) {
            $parsed = self::parse($pdf);
            $map = [];
            foreach (array_keys($parsed['objects']) as $oldId) {
                $map[$oldId] = $nextId++;
            }

            foreach ($parsed['objects'] as $oldId => $raw) {
                $objects[$map[$oldId]] = self::renumber($raw, $map);
            }

            $docInfos[] = [
                'root' => $map[$parsed['root']],
                'pages' => $map[$parsed['pages']],
                'info' => $parsed['info'] ? $map[$parsed['info']] : null,
                'count' => $parsed['count'],
            ];
        }

        $mergedPagesId = $nextId++;
        $kids = [];
        $total = 0;
        foreach ($docInfos as $doc) {
            $kids[] = $doc['pages'] . ' 0 R';
            $total += $doc['count'];
            // Marca el nodo de páginas de cada documento como hijo del nuevo nodo raíz.
            $objects[$doc['pages']] = preg_replace(
                '/<</',
                '<< /Parent ' . $mergedPagesId . ' 0 R ',
                $objects[$doc['pages']],
                1
            );
        }
        $objects[$mergedPagesId] = '<< /Type /Pages /Kids [ ' . implode(' ', $kids) . ' ] /Count ' . $total . ' >>';

        $root = $docInfos[0]['root'];
        $objects[$root] = preg_replace(
            '/\/Pages\s+\d+\s+\d+\s+R/',
            '/Pages ' . $mergedPagesId . ' 0 R',
            $objects[$root],
            1
        );

        ksort($objects);
        $out = "%PDF-1.7\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($out);
            $out .= $id . " 0 obj\n" . trim($body) . "\nendobj\n";
        }

        $size = max(array_keys($objects)) + 1;
        $xrefPos = strlen($out);
        $out .= "xref\n0 " . $size . "\n0000000000 65535 f \n";
        for ($id = 1; $id < $size; $id++) {
            if (isset($offsets[$id])) {
                $out .= sprintf("%010d 00000 n \n", $offsets[$id]);
            } else {
                $out .= "0000000000 65535 f \n";
            }
        }

        $info = $docInfos[0]['info'];
        $out .= "trailer\n<< /Size " . $size . " /Root " . $root . " 0 R"
            . ($info ? ' /Info ' . $info . ' 0 R' : '')
            . " >>\nstartxref\n" . $xrefPos . "\n%%EOF\n";

        return $out;
    }

    private static function parse(string $pdf): array
    {
        preg_match_all('/startxref\s+(\d+)/', $pdf, $matches);
        $xrefPos = (int) end($matches[1]);

        $xref = substr($pdf, $xrefPos);
        if (! preg_match('/^xref\s+0\s+(\d+)/', $xref, $header)) {
            throw new \RuntimeException('PDF sin tabla xref clásica.');
        }
        $size = (int) $header[1];

        preg_match_all('/^(\d{10}) (\d{5}) ([nf])/m', $xref, $entries, PREG_SET_ORDER);
        $offsets = [];
        for ($i = 1; $i < $size; $i++) {
            $entry = $entries[$i] ?? null;
            if ($entry && $entry[3] === 'n') {
                $offsets[$i] = (int) $entry[1];
            }
        }

        $sorted = $offsets;
        asort($sorted);
        $ids = array_keys($sorted);
        $objects = [];
        foreach ($ids as $index => $id) {
            $start = $sorted[$id];
            $end = $sorted[$ids[$index + 1] ?? null] ?? $xrefPos;
            $raw = substr($pdf, $start, $end - $start);
            $raw = preg_replace('/^\d+\s+\d+\s+obj\s*/', '', $raw, 1);
            $raw = preg_replace('/\s*endobj\s*$/', '', $raw, 1);
            $objects[$id] = trim($raw);
        }

        $trailer = substr($xref, strpos($xref, 'trailer') ?: 0);
        if (! preg_match('/\/Root\s+(\d+)\s+\d+\s+R/', $trailer, $rootMatch)) {
            throw new \RuntimeException('PDF sin /Root.');
        }
        $root = (int) $rootMatch[1];
        $info = preg_match('/\/Info\s+(\d+)\s+\d+\s+R/', $trailer, $infoMatch) ? (int) $infoMatch[1] : null;

        $catalog = $objects[$root] ?? '';
        if (! preg_match('/\/Pages\s+(\d+)\s+\d+\s+R/', $catalog, $pagesMatch)) {
            throw new \RuntimeException('PDF sin /Pages.');
        }
        $pages = (int) $pagesMatch[1];
        $pagesRaw = $objects[$pages] ?? '';
        $count = preg_match('/\/Count\s+(\d+)/', $pagesRaw, $countMatch) ? (int) $countMatch[1] : 1;

        return compact('objects', 'root', 'pages', 'info', 'count');
    }

    private static function renumber(string $raw, array $map): string
    {
        $streamPos = null;
        if (preg_match('/>>\s*stream/', $raw, $m, PREG_OFFSET_CAPTURE)) {
            $streamPos = $m[0][1] + strlen('>>');
        }

        $head = $streamPos === null ? $raw : substr($raw, 0, $streamPos);
        $tail = $streamPos === null ? '' : substr($raw, $streamPos);

        $head = preg_replace_callback('/(\d+)\s+(\d+)\s+R\b/', function ($m) use ($map) {
            $old = (int) $m[1];
            return isset($map[$old]) ? $map[$old] . ' 0 R' : $m[0];
        }, $head);

        return $head . $tail;
    }
}
