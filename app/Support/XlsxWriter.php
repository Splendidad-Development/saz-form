<?php

namespace App\Support;

use RuntimeException;
use XMLWriter;
use ZipArchive;

/**
 * Writes a single-sheet Excel (.xlsx) workbook without external dependencies.
 *
 * Rows are streamed to disk, so large exports do not need to fit in memory.
 * Every text value is written as an inline string, which Excel never
 * evaluates as a formula.
 */
class XlsxWriter
{
    private const string SpreadsheetNamespace = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const string RelationshipNamespace = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private const int HeaderStyle = 1;

    /**
     * Write the workbook to the given path.
     *
     * @param  list<array{label: string, width: int}>  $columns
     * @param  iterable<array<int, int|float|string|null>>  $rows
     */
    public function write(string $path, string $sheetName, array $columns, iterable $rows): void
    {
        $sheetPath = $this->writeSheet($columns, $rows);

        try {
            $zip = new ZipArchive;

            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException("Unable to create the workbook at [{$path}].");
            }

            $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
            $zip->addFromString('_rels/.rels', $this->rootRelationshipsXml());
            $zip->addFromString('xl/workbook.xml', $this->workbookXml($sheetName));
            $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelationshipsXml());
            $zip->addFromString('xl/styles.xml', $this->stylesXml());
            $zip->addFile($sheetPath, 'xl/worksheets/sheet1.xml');

            if (! $zip->close()) {
                throw new RuntimeException("Unable to save the workbook at [{$path}].");
            }
        } finally {
            @unlink($sheetPath);
        }
    }

    /**
     * Stream the worksheet XML into a temporary file and return its path.
     *
     * @param  list<array{label: string, width: int}>  $columns
     * @param  iterable<array<int, int|float|string|null>>  $rows
     */
    private function writeSheet(array $columns, iterable $rows): string
    {
        $sheetPath = tempnam(sys_get_temp_dir(), 'xlsx-sheet-');

        if ($sheetPath === false) {
            throw new RuntimeException('Unable to create a temporary worksheet file.');
        }

        $xml = new XMLWriter;
        $xml->openUri($sheetPath);
        $xml->startDocument('1.0', 'UTF-8', 'yes');
        $xml->startElement('worksheet');
        $xml->writeAttribute('xmlns', self::SpreadsheetNamespace);
        $xml->writeAttribute('xmlns:r', self::RelationshipNamespace);

        $xml->startElement('sheetViews');
        $xml->startElement('sheetView');
        $xml->writeAttribute('workbookViewId', '0');
        $xml->startElement('pane');
        $xml->writeAttribute('ySplit', '1');
        $xml->writeAttribute('topLeftCell', 'A2');
        $xml->writeAttribute('activePane', 'bottomLeft');
        $xml->writeAttribute('state', 'frozen');
        $xml->endElement();
        $xml->endElement();
        $xml->endElement();

        $xml->startElement('cols');
        foreach ($columns as $index => $column) {
            $xml->startElement('col');
            $xml->writeAttribute('min', (string) ($index + 1));
            $xml->writeAttribute('max', (string) ($index + 1));
            $xml->writeAttribute('width', (string) $column['width']);
            $xml->writeAttribute('customWidth', '1');
            $xml->endElement();
        }
        $xml->endElement();

        $xml->startElement('sheetData');
        $this->writeRow($xml, 1, array_column($columns, 'label'), self::HeaderStyle);

        $rowNumber = 1;
        foreach ($rows as $row) {
            $this->writeRow($xml, ++$rowNumber, $row);
        }
        $xml->endElement();

        $xml->startElement('autoFilter');
        $xml->writeAttribute('ref', 'A1:'.$this->columnLetter(count($columns) - 1).$rowNumber);
        $xml->endElement();

        $xml->endElement();
        $xml->endDocument();
        $xml->flush();

        return $sheetPath;
    }

    /**
     * Write one row of cells.
     *
     * @param  array<int, int|float|string|null>  $values
     */
    private function writeRow(XMLWriter $xml, int $rowNumber, array $values, ?int $style = null): void
    {
        $xml->startElement('row');
        $xml->writeAttribute('r', (string) $rowNumber);

        foreach (array_values($values) as $index => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $xml->startElement('c');
            $xml->writeAttribute('r', $this->columnLetter($index).$rowNumber);

            if ($style !== null) {
                $xml->writeAttribute('s', (string) $style);
            }

            if (is_int($value) || is_float($value)) {
                $xml->writeElement('v', (string) $value);
            } else {
                $xml->writeAttribute('t', 'inlineStr');
                $xml->startElement('is');
                $xml->startElement('t');
                $xml->writeAttribute('xml:space', 'preserve');
                $xml->text($this->removeInvalidXmlCharacters($value));
                $xml->endElement();
                $xml->endElement();
            }

            $xml->endElement();
        }

        $xml->endElement();
    }

    /**
     * Convert a zero-based column index into its spreadsheet letter (0 => A, 26 => AA).
     */
    private function columnLetter(int $index): string
    {
        $letter = '';

        for ($index++; $index > 0; $index = intdiv($index - 1, 26)) {
            $letter = chr(65 + (($index - 1) % 26)).$letter;
        }

        return $letter;
    }

    /**
     * Strip characters that are not allowed in XML 1.0 documents.
     */
    private function removeInvalidXmlCharacters(string $value): string
    {
        return (string) preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $value);
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="'.self::RelationshipNamespace.'/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbookXml(string $sheetName): string
    {
        $sheetName = htmlspecialchars(mb_substr(str_replace(['\\', '/', '?', '*', '[', ']', ':'], '', $sheetName), 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="'.self::SpreadsheetNamespace.'" xmlns:r="'.self::RelationshipNamespace.'">'
            .'<sheets><sheet name="'.$sheetName.'" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function workbookRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="'.self::RelationshipNamespace.'/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="'.self::RelationshipNamespace.'/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="'.self::SpreadsheetNamespace.'">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/><family val="2"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF00667A"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }
}
