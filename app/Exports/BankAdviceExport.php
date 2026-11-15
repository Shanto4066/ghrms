<?php

namespace App\Exports;

use App\Support\AmountInWords;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Bank Advice letter (salary transfer request) with the employee table.
 * The whole sheet is drawn in the AfterSheet event for exact control of the
 * letter layout (columns A-D, Tahoma 10, portrait A4, fit to one page wide).
 *
 * Letter/bank/account values come from config/salary_advice.php (static for now).
 */
class BankAdviceExport implements FromArray, WithEvents, WithTitle
{
    private const FONT = 'Tahoma';
    private const SIZE = 10;

    /**
     * @param  iterable  $rows  objects/arrays with: name, account_no, amount
     * @param  Carbon    $month first day of the salary month
     */
    public function __construct(private iterable $rows, private Carbon $month)
    {
    }

    public function array(): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Bank Advice';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->draw($event->sheet->getDelegate());
            },
        ];
    }

    private function draw(Worksheet $ws): void
    {
        $cfg = config('salary_advice');
        $ws->getParent()->getDefaultStyle()->getFont()->setName(self::FONT)->setSize(self::SIZE);

        foreach (['A' => 8, 'B' => 46, 'C' => 30, 'D' => 22] as $col => $w) {
            $ws->getColumnDimension($col)->setWidth($w);
        }
        $ws->setShowGridlines(false);

        // ---- letter ----
        $ws->setCellValue('A1', Carbon::now()->format('l, F j Y'));
        $ws->setCellValue('A3', $cfg['bank']['to'] ?? 'Manager,');
        $ws->getStyle('A3')->getFont()->setBold(true);
        $ws->setCellValue('A4', $cfg['bank']['name'] ?? '');
        $ws->setCellValue('A5', $cfg['bank']['branch'] ?? '');
        $ws->setCellValue('A6', $cfg['bank']['city'] ?? '');

        $subject = new RichText();
        $this->run($subject, 'Subject', true);
        $this->run($subject, ' : Salary Transfer For The Month of ');
        $this->run($subject, strtoupper($this->month->format('M-Y')), true);
        $ws->getCell('A8')->setValue($subject);

        $ws->setCellValue('A10', 'Dear Sir,');
        $ws->setCellValue('A11', 'We Would like to inform you to transfer the salary amount summarized below to the');

        $l12 = new RichText();
        $this->run($l12, 'respective person from our account in the name of ');
        $this->run($l12, '"' . ($cfg['account_name'] ?? '') . '"', true);
        $this->run($l12, ' A/C No. ');
        $this->run($l12, '"' . ($cfg['account_no'] ?? '') . '"', true);
        $ws->getCell('A12')->setValue($l12);

        $ws->setCellValue('A13', 'We have provided you the excel copy of data through email: ' . ($cfg['email'] ?? '') . ' and confirm you that the excel');
        $ws->setCellValue('A14', 'copy of data is true and exact with Hard copy (Forwarding signed by authorized signatory) of data submitted to you.');
        $ws->setCellValue('A15', 'For any deviation with excel copy and hard copy (Forwarding signed by authorized signatory) the contains in the excel');
        $ws->setCellValue('A16', 'copy will be treated as final.');

        // letter lines span A:D so they print in full without relying on overflow
        foreach ([1, 3, 4, 5, 6, 8, 10, 11, 12, 13, 14, 15, 16] as $r) {
            $ws->mergeCells("A{$r}:D{$r}");
            $ws->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        }

        // ---- table ----
        $h = 17;
        foreach (['A' => 'Sl #', 'B' => 'Name Of Employee', 'C' => 'Account Number', 'D' => 'Amount (BDT)'] as $col => $text) {
            $ws->setCellValue("{$col}{$h}", $text);
        }
        $ws->getStyle("A{$h}:D{$h}")->getFont()->setBold(true);
        $ws->getStyle("A{$h}:D{$h}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $r = $h + 1;
        $sl = 0;
        $total = 0.0;
        foreach ($this->rows as $row) {
            $row = (object) $row;
            $sl++;
            $amount = round((float) $row->amount, 2);
            $total += $amount;
            $ws->setCellValue("A{$r}", $sl);
            $ws->setCellValue("B{$r}", (string) $row->name);
            $ws->setCellValueExplicit("C{$r}", (string) ($row->account_no ?? ''), DataType::TYPE_STRING);
            $ws->setCellValue("D{$r}", $amount);
            $r++;
        }
        $last = $r - 1; // last data row (== $h when there are no employees)

        if ($sl > 0) {
            $ws->getStyle("A" . ($h + 1) . ":A{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $ws->getStyle("C" . ($h + 1) . ":C{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $ws->getStyle("C" . ($h + 1) . ":C{$last}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $ws->getStyle("D" . ($h + 1) . ":D{$last}")->getNumberFormat()->setFormatCode('#,##0');
            $ws->getStyle("D" . ($h + 1) . ":D{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        // total row
        $t = $r;
        $ws->setCellValue("A{$t}", 'Total');
        $ws->setCellValue("B{$t}", $sl);
        $ws->setCellValue("D{$t}", $total);
        $ws->getStyle("A{$t}:D{$t}")->getFont()->setBold(true);
        $ws->getStyle("B{$t}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("D{$t}")->getNumberFormat()->setFormatCode('#,##0');
        $ws->getStyle("D{$t}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $ws->getStyle("A{$h}:D{$t}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // amount in words
        $w = $t + 1;
        $ws->setCellValue("A{$w}", 'In Words: ' . AmountInWords::taka($total));
        $ws->mergeCells("A{$w}:D{$w}");
        $ws->getStyle("A{$w}")->getFont()->setBold(true)->setItalic(true);
        $ws->getStyle("A{$w}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $ws->getRowDimension($w)->setRowHeight(30);

        // signatures (two blank rows, then a ruled line with the caption)
        $s = $w + 4;
        $ws->setCellValue("A{$s}", 'Authorized Signatory');
        $ws->setCellValue("C{$s}", 'Authorized Signatory');
        $ws->mergeCells("A{$s}:B{$s}");
        $ws->mergeCells("C{$s}:D{$s}");
        $ws->getStyle("A{$s}:D{$s}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A{$s}:A{$s}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        $ws->getStyle("B{$s}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        $ws->getStyle("C{$s}:D{$s}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        // ---- page setup ----
        $ws->getPageSetup()
            ->setPrintArea("A1:D{$s}")
            ->setOrientation(PageSetup::ORIENTATION_PORTRAIT)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $ws->getSheetView()->setZoomScale(100);
        $ws->getPageSetup()->setFitToPage(true);
        $ws->getPageMargins()->setLeft(0.6)->setRight(0.6)->setTop(0.7)->setBottom(0.7);
        $ws->getPageSetup()->setHorizontalCentered(true);
    }

    private function run(RichText $rt, string $text, bool $bold = false): void
    {
        $run = $rt->createTextRun($text);
        $run->getFont()->setName(self::FONT)->setSize(self::SIZE)->setBold($bold);
    }
}
