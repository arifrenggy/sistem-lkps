<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Pembuat dokumen sederhana tanpa dependensi eksternal.
 *
 * Menghasilkan berkas PDF, XLSX, dan DOCX yang benar-benar valid
 * (bukan teks polos yang hanya diberi ekstensi).
 */
class DocumentExporter
{
    /**
     * @param  array<string, scalar|null>  $rows  Label => nilai
     * @return array{0: string, 1: string, 2: string} [nama_berkas, mime, isi]
     */
    public static function make(string $format, string $title, array $rows): array
    {
        $base = self::slug($title);

        return match (strtolower($format)) {
            'excel', 'xlsx' => [
                $base.'.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                self::xlsx($title, $rows),
            ],
            'word', 'docx' => [
                $base.'.docx',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                self::docx($title, $rows),
            ],
            default => [
                $base.'.pdf',
                'application/pdf',
                self::pdf($title, $rows),
            ],
        };
    }

    public static function slug(string $title): string
    {
        $slug = preg_replace('/[^A-Za-z0-9]+/', '_', $title) ?? '';
        $slug = trim($slug, '_');

        return $slug !== '' ? $slug : 'dokumen';
    }

    /**
     * @param  array<string, scalar|null>  $rows
     */
    private static function pdf(string $title, array $rows): string
    {
        $lines = [self::ansi($title), str_repeat('-', 90)];

        foreach ($rows as $label => $value) {
            $text = self::ansi($label.': '.self::stringify($value));
            foreach (self::wrap($text, 92) as $index => $chunk) {
                $lines[] = $index === 0 ? $chunk : '    '.$chunk;
            }
        }

        $lines[] = '';
        $lines[] = self::ansi('Diekspor: '.now()->format('d/m/Y H:i'));

        // Satu halaman A4, maksimal 45 baris teks.
        if (count($lines) > 45) {
            $lines = array_slice($lines, 0, 44);
            $lines[] = self::ansi('... (data dipotong, gunakan format Excel untuk daftar lengkap)');
        }

        $content = "BT\n/F1 11 Tf\n50 800 Td\n16 TL\n";
        foreach ($lines as $line) {
            $content .= '('.self::escape($line).") Tj\nT*\n";
        }
        $content .= "ET\n";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            "<< /Length ".strlen($content)." >>\nstream\n".$content.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $size = count($objects) + 1;

        $pdf .= "xref\n0 ".$size."\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size ".$size." /Root 1 0 R >>\nstartxref\n".$xrefPosition."\n%%EOF\n";

        return $pdf;
    }

    /**
     * @param  array<string, scalar|null>  $rows
     */
    private static function xlsx(string $title, array $rows): string
    {
        $sheetRows = [
            '<row r="1"><c r="A1" t="inlineStr"><is><t>'.self::xml($title).'</t></is></c></row>',
        ];

        $line = 2;
        foreach ($rows as $label => $value) {
            $sheetRows[] = '<row r="'.$line.'">'
                .'<c r="A'.$line.'" t="inlineStr"><is><t>'.self::xml($label).'</t></is></c>'
                .'<c r="B'.$line.'" t="inlineStr"><is><t>'.self::xml(self::stringify($value)).'</t></is></c>'
                .'</row>';
            $line++;
        }

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetData>'.implode('', $sheetRows).'</sheetData>'
            .'</worksheet>';

        return self::zip([
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"'
                .' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="Dokumen" sheetId="1" r:id="rId1"/></sheets>'
                .'</workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'</Relationships>',
            'xl/worksheets/sheet1.xml' => $sheet,
        ]);
    }

    /**
     * @param  array<string, scalar|null>  $rows
     */
    private static function docx(string $title, array $rows): string
    {
        $paragraphs = ['<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="32"/></w:rPr><w:t xml:space="preserve">'.self::xml($title).'</w:t></w:r></w:p>'];

        foreach ($rows as $label => $value) {
            $paragraphs[] = '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t xml:space="preserve">'.self::xml($label).': </w:t></w:r>'
                .'<w:r><w:t xml:space="preserve">'.self::xml(self::stringify($value)).'</w:t></w:r></w:p>';
        }

        $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'.implode('', $paragraphs)
            .'<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440"/></w:sectPr>'
            .'</w:body></w:document>';

        return self::zip([
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
                .'</Relationships>',
            'word/document.xml' => $document,
        ]);
    }

    /**
     * @param  array<string, string>  $files
     */
    private static function zip(array $files): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip tidak tersedia pada server ini.');
        }

        $path = tempnam(sys_get_temp_dir(), 'lkps_export_');

        if ($path === false) {
            throw new RuntimeException('Tidak dapat membuat berkas sementara untuk ekspor.');
        }

        $zip = new ZipArchive();
        $opened = $zip->open($path, ZipArchive::OVERWRITE);

        if ($opened !== true) {
            @unlink($path);

            throw new RuntimeException('Tidak dapat membuat arsip dokumen.');
        }

        foreach ($files as $name => $contents) {
            $zip->addFromString($name, $contents);
        }

        $zip->close();

        $contents = (string) file_get_contents($path);
        @unlink($path);

        return $contents;
    }

    /**
     * @return array<int, string>
     */
    private static function wrap(string $text, int $limit): array
    {
        return explode("\n", wordwrap($text, $limit, "\n", true));
    }

    private static function stringify(mixed $value): string
    {
        if (is_null($value) || $value === '') {
            return '-';
        }

        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '-';
        }

        return (string) $value;
    }

    private static function ansi(string $text): string
    {
        $converted = @iconv('UTF-8', 'CP1252//TRANSLIT', $text);

        return $converted === false ? $text : $converted;
    }

    private static function escape(string $text): string
    {
        return str_replace(['\\', '(', ')', "\r"], ['\\\\', '\\(', '\\)', ''], $text);
    }

    private static function xml(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
