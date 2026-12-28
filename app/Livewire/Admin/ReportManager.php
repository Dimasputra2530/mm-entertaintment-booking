<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ReportManager extends Component
{
    use WithPagination;

    public string $dateFrom = '';
    public string $dateTo = '';
    public string $categoryFilter = '';
    public string $exportFormat = 'csv';
    public int $perPage = 15;

    protected $queryString = ['dateFrom', 'dateTo', 'categoryFilter', 'page'];

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Booking::with(['customer', 'room.category', 'details.package'])
            ->where('status', 'Dikonfirmasi')
            ->whereHas('payment', fn($q) => $q->where('payment_status', 'Lunas'));

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }
        if ($this->categoryFilter) {
            $query->whereHas('room.category', fn($q) => $q->where('slug', $this->categoryFilter));
        }

        $bookings = $query->latest()->paginate($this->perPage);
        $baseQuery = clone $query;
        $totalRevenue = $baseQuery->sum('total_amount');
        $totalBookings = $baseQuery->count();
        $avgDuration = $this->calculateAvgDuration($baseQuery);
        $topRoom = $this->getTopRoom($baseQuery);

        $categories = RoomCategory::where('is_active', true)->get();

        return view('livewire.admin.report-manager', [
            'bookings' => $bookings,
            'categories' => $categories,
            'totalRevenue' => $totalRevenue,
            'totalBookings' => $totalBookings,
            'avgDuration' => $avgDuration,
            'topRoom' => $topRoom,
        ]);
    }

    private function calculateAvgDuration($query): float
    {
        $bookings = $query->get(['check_in_at', 'check_out_at']);
        if ($bookings->isEmpty()) return 0;

        $totalMinutes = $bookings->sum(fn($b) => $b->check_in_at && $b->check_out_at
            ? $b->check_in_at->diffInMinutes($b->check_out_at)
            : 0);

        return round($totalMinutes / $bookings->count() / 60, 1);
    }

    private function getTopRoom($query): ?string
    {
        $topRoom = $query->reorder()
            ->select('room_id')
            ->selectRaw('count(*) as cnt, MAX(created_at) as last_created_at')
            ->groupBy('room_id')
            ->orderByDesc('cnt')
            ->orderByDesc('last_created_at')
            ->with('room')
            ->first();

        return $topRoom?->room?->name;
    }

    public function exportCsv()
    {
        $bookings = Booking::with(['customer', 'room.category', 'details.package'])
            ->where('status', 'Dikonfirmasi')
            ->whereHas('payment', fn($q) => $q->where('payment_status', 'Lunas'))
            ->when($this->dateFrom, fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->categoryFilter, fn($q) => $q->whereHas('room.category', fn($cq) => $cq->where('slug', $this->categoryFilter)))
            ->latest()
            ->get();

        $headers = [
            'Kode Booking',
            'Tanggal Booking',
            'Pelanggan',
            'Email',
            'Kategori',
            'Ruangan',
            'Check-in',
            'Check-out',
            'Total (Rp)',
            'Paket',
        ];

        $rows = $bookings->map(fn($b) => [
            $b->booking_code,
            $b->created_at->format('d M Y H:i'),
            $b->customer?->name ?? '-',
            $b->customer?->email ?? '-',
            $b->room?->category?->name ?? '-',
            $b->room?->name ?? '-',
            $b->check_in_at?->format('d M Y H:i') ?? '-',
            $b->check_out_at?->format('d M Y H:i') ?? '-',
            (float) $b->total_amount,
            $b->details->pluck('package.name')->implode(', '),
        ])->all();

        $xml = fn(string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $columnName = function (int $number): string {
            $name = '';
            while ($number > 0) {
                $number--;
                $name = chr(65 + ($number % 26)) . $name;
                $number = intdiv($number, 26);
            }
            return $name;
        };

        $sheetRows = '';
        foreach (array_merge([$headers], $rows) as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $sheetRows .= '<row r="' . $excelRow . '">';
            foreach ($row as $columnIndex => $value) {
                $cell = $columnName($columnIndex + 1) . $excelRow;
                if ($rowIndex > 0 && $columnIndex === 8 && is_numeric($value)) {
                    $sheetRows .= '<c r="' . $cell . '" s="2"><v>' . $value . '</v></c>';
                    continue;
                }

                $style = $rowIndex === 0 ? ' s="1"' : '';
                $sheetRows .= '<c r="' . $cell . '" t="inlineStr"' . $style . '><is><t xml:space="preserve">'
                    . $xml((string) $value) . '</t></is></c>';
            }
            $sheetRows .= '</row>';
        }

        $lastRow = count($rows) + 1;
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols><col min="1" max="1" width="20" customWidth="1"/><col min="2" max="2" width="22" customWidth="1"/>'
            . '<col min="3" max="6" width="24" customWidth="1"/><col min="7" max="8" width="22" customWidth="1"/>'
            . '<col min="9" max="9" width="18" customWidth="1"/><col min="10" max="10" width="36" customWidth="1"/></cols>'
            . '<sheetData>' . $sheetRows . '</sheetData><autoFilter ref="A1:J' . $lastRow . '"/></worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;Rp&quot; #,##0.00"/></numFmts>'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E78"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';

        $temporaryFile = tempnam(sys_get_temp_dir(), 'booking-report-');
        $archive = new \ZipArchive();
        if ($temporaryFile === false || $archive->open($temporaryFile, \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat membuat file XLSX.');
        }

        $archive->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $archive->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $archive->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>'
            . '<sheet name="Laporan Booking" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $archive->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $archive->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $archive->addFromString('xl/styles.xml', $stylesXml);
        $archive->close();

        $filename = 'laporan_booking_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($temporaryFile) {
            try {
                readfile($temporaryFile);
            } finally {
                @unlink($temporaryFile);
            }
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
