<?php

namespace App\Services;

use Illuminate\Support\Collection;
use ZipArchive;

class LogExcelExportService
{
    public function generateXlsx(Collection $logs, string $typeFilter = ''): string
    {
        $sheets = [];

        if ($typeFilter === 'OPERATION' || $typeFilter === '') {
            $sheets[] = $this->buildOperationSheet($logs->where('type', 'OPERATION'));
        }
        if ($typeFilter === 'DAMAGE' || $typeFilter === '') {
            $sheets[] = $this->buildDamageSheet($logs->where('type', 'DAMAGE'));
        }
        if ($typeFilter === 'MAINTENANCE' || $typeFilter === '') {
            $sheets[] = $this->buildMaintenanceSheet($logs->where('type', 'MAINTENANCE'));
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml(count($sheets)));
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml($sheets));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml(count($sheets)));
        $zip->addFromString('xl/styles.xml', $this->stylesXml());

        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $zip->addFromString("xl/worksheets/sheet{$sheetNum}.xml", $this->worksheetXml($sheet));
        }

        $zip->close();

        return $tmpFile;
    }

    private function buildOperationSheet(Collection $logs): array
    {
        $headers = [
            ['text' => 'Asset_ID', 'style' => 1, 'width' => 12],
            ['text' => 'Date', 'style' => 1, 'width' => 13],
            ['text' => 'Waktu Start', 'style' => 1, 'width' => 18],
            ['text' => 'Waktu End', 'style' => 1, 'width' => 18],
            ['text' => 'Durasi (jam)', 'style' => 2, 'width' => 14],
            ['text' => 'Bulan', 'style' => 2, 'width' => 12],
        ];

        $rows = [];
        foreach ($logs as $log) {
            $start = $log->operation_start_at;
            $end = $log->operation_end_at;
            $durasi = ($start && $end) ? number_format(max(0, $start->diffInMinutes($end)) / 60, 2, '.', '') : '';
            $bulan = ($start ?? $log->log_date)?->format('M-Y') ?? '';

            $rows[] = [
                ['v' => $log->asset?->code ?? '', 'type' => 's'],
                ['v' => $log->log_date?->format('n/j/Y') ?? '', 'type' => 's'],
                ['v' => $start?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $end?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $durasi, 'type' => $durasi !== '' ? 'n' : 's'],
                ['v' => $bulan, 'type' => 's'],
            ];
        }

        return ['name' => 'Log_Operation', 'headers' => $headers, 'rows' => $rows];
    }

    private function buildDamageSheet(Collection $logs): array
    {
        $headers = [
            ['text' => 'Asset_ID', 'style' => 1, 'width' => 11],
            ['text' => 'Component_ID', 'style' => 1, 'width' => 14],
            ['text' => 'Component', 'style' => 2, 'width' => 25],
            ['text' => 'Failure Start', 'style' => 1, 'width' => 18],
            ['text' => 'Repair End', 'style' => 1, 'width' => 18],
            ['text' => 'Failure Mode', 'style' => 1, 'width' => 22],
            ['text' => 'Failure Cause', 'style' => 1, 'width' => 22],
            ['text' => 'Status', 'style' => 1, 'width' => 10],
            ['text' => 'Downtime (jam)', 'style' => 2, 'width' => 15],
            ['text' => 'Bulan', 'style' => 2, 'width' => 12],
        ];

        $rows = [];
        foreach ($logs as $log) {
            $start = $log->failure_start_at;
            $end = $log->repair_end_at;
            $downtime = ($start && $end) ? number_format(max(0, $start->diffInMinutes($end)) / 60, 2, '.', '') : '';
            $bulan = ($start ?? $log->log_date)?->format('M-Y') ?? '';

            $rows[] = [
                ['v' => $log->asset?->code ?? '', 'type' => 's'],
                ['v' => $log->component?->code ?? '', 'type' => 's'],
                ['v' => $log->component ? ($log->component->code . ' - ' . $log->component->name) : '', 'type' => 's'],
                ['v' => $start?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $end?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $log->failure_mode ?? '', 'type' => 's'],
                ['v' => $log->failure_cause ?? '', 'type' => 's'],
                ['v' => $log->status, 'type' => 's'],
                ['v' => $downtime, 'type' => $downtime !== '' ? 'n' : 's'],
                ['v' => $bulan, 'type' => 's'],
            ];
        }

        return ['name' => 'Log_Damage', 'headers' => $headers, 'rows' => $rows];
    }

    private function buildMaintenanceSheet(Collection $logs): array
    {
        $headers = [
            ['text' => 'Asset_ID', 'style' => 1, 'width' => 11],
            ['text' => 'Component_ID', 'style' => 1, 'width' => 14],
            ['text' => 'Component', 'style' => 2, 'width' => 25],
            ['text' => 'Scheduled Date', 'style' => 1, 'width' => 18],
            ['text' => 'Actual Start', 'style' => 1, 'width' => 18],
            ['text' => 'Maintenance End', 'style' => 1, 'width' => 18],
            ['text' => 'Status', 'style' => 1, 'width' => 10],
            ['text' => 'Durasi (jam)', 'style' => 2, 'width' => 14],
            ['text' => 'Selisih Jadwal-Aktual (hari)', 'style' => 2, 'width' => 24],
            ['text' => 'Bulan', 'style' => 2, 'width' => 12],
        ];

        $rows = [];
        foreach ($logs as $log) {
            $sched = $log->scheduled_at;
            $actual = $log->actual_start_at;
            $end = $log->maintenance_end_at;
            $durasi = ($actual && $end) ? number_format(max(0, $actual->diffInMinutes($end)) / 60, 2, '.', '') : '';
            $selisih = ($sched && $actual) ? number_format(($actual->getTimestamp() - $sched->getTimestamp()) / 86400, 2, '.', '') : '';
            $bulan = ($actual ?? $sched ?? $log->log_date)?->format('M-Y') ?? '';

            $rows[] = [
                ['v' => $log->asset?->code ?? '', 'type' => 's'],
                ['v' => $log->component?->code ?? '', 'type' => 's'],
                ['v' => $log->component ? ($log->component->code . ' - ' . $log->component->name) : '', 'type' => 's'],
                ['v' => $sched?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $actual?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $end?->format('n/j/Y G:i') ?? '', 'type' => 's'],
                ['v' => $log->status, 'type' => 's'],
                ['v' => $durasi, 'type' => $durasi !== '' ? 'n' : 's'],
                ['v' => $selisih, 'type' => $selisih !== '' ? 'n' : 's'],
                ['v' => $bulan, 'type' => 's'],
            ];
        }

        return ['name' => 'Log_Maintenance', 'headers' => $headers, 'rows' => $rows];
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }

    private function esc(string $val): string
    {
        return htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function worksheetXml(array $sheet): string
    {
        $colCount = count($sheet['headers']);
        $lastCol = $this->colLetter($colCount - 1);
        $lastRow = count($sheet['rows']) + 1;

        $colsXml = '<cols>';
        foreach ($sheet['headers'] as $i => $h) {
            $n = $i + 1;
            $colsXml .= '<col min="' . $n . '" max="' . $n . '" width="' . $h['width'] . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $rowsXml = '<row r="1" ht="26" customHeight="1">';
        foreach ($sheet['headers'] as $i => $h) {
            $ref = $this->colLetter($i) . '1';
            $rowsXml .= '<c r="' . $ref . '" s="' . $h['style'] . '" t="inlineStr"><is><t>' . $this->esc($h['text']) . '</t></is></c>';
        }
        $rowsXml .= '</row>';

        foreach ($sheet['rows'] as $rIdx => $row) {
            $rowNum = $rIdx + 2;
            $rowsXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $cell) {
                $ref = $this->colLetter($cIdx) . $rowNum;
                $val = (string) $cell['v'];
                if ($cell['type'] === 'n' && is_numeric($val)) {
                    $rowsXml .= '<c r="' . $ref . '" s="4"><v>' . $val . '</v></c>';
                } else {
                    $rowsXml .= '<c r="' . $ref . '" s="3" t="inlineStr"><is><t>' . $this->esc($val) . '</t></is></c>';
                }
            }
            $rowsXml .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView></sheetViews>'
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<autoFilter ref="A1:' . $lastCol . $lastRow . '"/>'
            . '</worksheet>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF375623"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFD9D9D9"/></left><right style="thin"><color rgb="FFD9D9D9"/></right><top style="thin"><color rgb="FFD9D9D9"/></top><bottom style="thin"><color rgb="FFD9D9D9"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="5">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="2" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private function workbookXml(array $sheets): string
    {
        $sheetsXml = '';
        foreach ($sheets as $idx => $s) {
            $id = $idx + 1;
            $sheetsXml .= '<sheet name="' . $this->esc($s['name']) . '" sheetId="' . $id . '" r:id="rId' . $id . '"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetsXml . '</sheets>'
            . '</workbook>';
    }

    private function workbookRelsXml(int $sheetCount): string
    {
        $rels = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $i . '.xml"/>';
        }
        $styleId = $sheetCount + 1;
        $rels .= '<Relationship Id="rId' . $styleId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $rels
            . '</Relationships>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function contentTypesXml(int $sheetCount): string
    {
        $overrides = '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';

        for ($i = 1; $i <= $sheetCount; $i++) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . $overrides
            . '</Types>';
    }
}
