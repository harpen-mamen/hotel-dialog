<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Schema;

class Reports extends Page
{
    protected string $view = 'filament.pages.reports';

    protected static ?string $title = 'Laporan';

    protected ?string $heading = 'Laporan Inventory';

    protected ?string $subheading = 'Filter data dan unduh laporan dalam format PDF.';

    protected static ?string $navigationLabel = 'Laporan';

    protected static ?int $navigationSort = 7;

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    public array $filters = [
        'report_type' => 'stock',
        'start_date' => null,
        'end_date' => null,
        'category_id' => null,
    ];

    public function mount(): void
    {
        $this->filters['report_type'] ??= 'stock';
        $this->filters['start_date'] ??= now()->startOfMonth()->toDateString();
        $this->filters['end_date'] ??= now()->toDateString();
        $this->filters['category_id'] ??= null;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->action('downloadPdf'),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Filter Laporan')
                    ->columns(4)
                    ->schema([
                        Select::make('filters.report_type')
                            ->label('Jenis Laporan')
                            ->options([
                                'complete' => 'Laporan Keseluruhan',
                                'stock' => 'Laporan Stok Barang',
                                'stock_in' => 'Laporan Barang Masuk',
                                'stock_out' => 'Laporan Barang Keluar',
                                'minimum' => 'Laporan Stok Minimum',
                            ])
                            ->required()
                            ->live(),
                        DatePicker::make('filters.start_date')
                            ->label('Tanggal Awal')
                            ->live(),
                        DatePicker::make('filters.end_date')
                            ->label('Tanggal Akhir')
                            ->live(),
                        Select::make('filters.category_id')
                            ->label('Kategori')
                            ->options(Category::query()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('Semua Kategori')
                            ->live(),
                    ]),
                View::make('filament.pages.reports-preview')
                    ->viewData(fn (): array => $this->getReportViewData()),
            ]);
    }

    public function downloadPdf()
    {
        $data = $this->getReportViewData();

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');

        $filename = str($data['title'])->slug('-') . '-' . now()->format('Ymd-His') . '.pdf';

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $filename,
        );
    }

    protected function getReportViewData(): array
    {
        $type = $this->filters['report_type'] ?? 'stock';
        $categoryId = $this->filters['category_id'] ?? null;
        $startDate = $this->filters['start_date'] ?? null;
        $endDate = $this->filters['end_date'] ?? null;

        $periodLabel = $this->buildPeriodLabel($startDate, $endDate, $type);

        return match ($type) {
            'complete' => $this->buildCompleteReport($startDate, $endDate, $categoryId, $periodLabel),
            'stock_in' => $this->buildStockInReport($startDate, $endDate, $categoryId, $periodLabel),
            'stock_out' => $this->buildStockOutReport($startDate, $endDate, $categoryId, $periodLabel),
            'minimum' => $this->buildMinimumStockReport($categoryId, $periodLabel),
            default => $this->buildStockReport($categoryId, $periodLabel),
        };
    }

    protected function buildPeriodLabel(?string $startDate, ?string $endDate, string $type): string
    {
        if (in_array($type, ['complete', 'stock_in', 'stock_out'], true) && ($startDate || $endDate)) {
            $start = $startDate ? Carbon::parse($startDate)->format('d M Y') : 'Awal';
            $end = $endDate ? Carbon::parse($endDate)->format('d M Y') : 'Hari ini';

            return "{$start} - {$end}";
        }

        return 'Per ' . now()->format('d M Y');
    }

    protected function buildStockReport(?int $categoryId, string $periodLabel): array
    {
        $query = Item::query()->with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $rows = $query->orderBy('name')->get()->map(fn (Item $item) => [
            $item->name,
            $item->category?->name ?? '-',
            $item->unit,
            $item->stock,
            $item->minimum_stock,
            $item->storage_location ?: '-',
        ])->all();

        return [
            'title' => 'Laporan Stok Barang',
            'period' => $periodLabel,
            'generated_at' => now()->format('d M Y H:i'),
            'columns' => ['Nama Barang', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Lokasi'],
            'rows' => $rows,
            'narrative' => $this->buildStockNarrative($categoryId),
        ];
    }

    protected function buildStockInReport(?string $startDate, ?string $endDate, ?int $categoryId, string $periodLabel): array
    {
        $query = StockIn::query()->with(['item.category']);

        if ($categoryId) {
            $query->whereHas('item', fn ($builder) => $builder->where('category_id', $categoryId));
        }

        if ($startDate) {
            $query->whereDate('date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date', '<=', $endDate);
        }

        $rows = $query->orderByDesc('date')->get()->map(fn (StockIn $record) => [
            $record->date?->format('d M Y') ?? '-',
            $record->item?->name ?? '-',
            $record->item?->category?->name ?? '-',
            $record->quantity,
            $record->item?->unit ?? '-',
            $record->source ?: '-',
            $record->note ?: '-',
        ])->all();

        return [
            'title' => 'Laporan Barang Masuk',
            'period' => $periodLabel,
            'generated_at' => now()->format('d M Y H:i'),
            'columns' => ['Tanggal', 'Barang', 'Kategori', 'Jumlah', 'Satuan', 'Sumber Barang', 'Catatan'],
            'rows' => $rows,
            'narrative' => $this->buildMovementNarrative('masuk', $startDate, $endDate, $categoryId),
        ];
    }

    protected function buildStockOutReport(?string $startDate, ?string $endDate, ?int $categoryId, string $periodLabel): array
    {
        $query = StockOut::query()->with(['item.category']);

        if ($categoryId) {
            $query->whereHas('item', fn ($builder) => $builder->where('category_id', $categoryId));
        }

        if ($startDate) {
            $query->whereDate('date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date', '<=', $endDate);
        }

        $rows = $query->orderByDesc('date')->get()->map(fn (StockOut $record) => [
            $record->date?->format('d M Y') ?? '-',
            $record->item?->name ?? '-',
            $record->item?->category?->name ?? '-',
            $record->quantity,
            $record->item?->unit ?? '-',
            $record->destination ?: '-',
            $record->note ?: '-',
        ])->all();

        return [
            'title' => 'Laporan Barang Keluar',
            'period' => $periodLabel,
            'generated_at' => now()->format('d M Y H:i'),
            'columns' => ['Tanggal', 'Barang', 'Kategori', 'Jumlah', 'Satuan', 'Tujuan', 'Catatan'],
            'rows' => $rows,
            'narrative' => $this->buildMovementNarrative('keluar', $startDate, $endDate, $categoryId),
        ];
    }

    protected function buildMinimumStockReport(?int $categoryId, string $periodLabel): array
    {
        $query = Item::query()->with('category')
            ->whereColumn('stock', '<=', 'minimum_stock');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $rows = $query->orderBy('stock')->get()->map(fn (Item $item) => [
            $item->name,
            $item->category?->name ?? '-',
            $item->unit,
            $item->stock,
            $item->minimum_stock,
            $item->storage_location ?: '-',
        ])->all();

        return [
            'title' => 'Laporan Stok Minimum',
            'period' => $periodLabel,
            'generated_at' => now()->format('d M Y H:i'),
            'columns' => ['Nama Barang', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Lokasi'],
            'rows' => $rows,
            'narrative' => $this->buildMinimumStockNarrative($categoryId),
        ];
    }

    protected function buildCompleteReport(?string $startDate, ?string $endDate, ?int $categoryId, string $periodLabel): array
    {
        $itemsQuery = Item::query()->with('category');
        $stockInsQuery = StockIn::query()->with(['item.category']);
        $stockOutsQuery = StockOut::query()->with(['item.category']);

        if ($categoryId) {
            $itemsQuery->where('category_id', $categoryId);
            $stockInsQuery->whereHas('item', fn ($builder) => $builder->where('category_id', $categoryId));
            $stockOutsQuery->whereHas('item', fn ($builder) => $builder->where('category_id', $categoryId));
        }

        if ($startDate) {
            $stockInsQuery->whereDate('date', '>=', $startDate);
            $stockOutsQuery->whereDate('date', '>=', $startDate);
        }

        if ($endDate) {
            $stockInsQuery->whereDate('date', '<=', $endDate);
            $stockOutsQuery->whereDate('date', '<=', $endDate);
        }

        $items = $itemsQuery->orderBy('name')->get();
        $stockIns = $stockInsQuery->orderByDesc('date')->get();
        $stockOuts = $stockOutsQuery->orderByDesc('date')->get();
        $minimumItems = $items->filter(fn (Item $item): bool => $item->stock <= $item->minimum_stock);

        $sections = [
            [
                'title' => 'Ringkasan',
                'columns' => ['Indikator', 'Nilai'],
                'rows' => [
                    ['Total jenis barang', $items->count()],
                    ['Total stok tersedia', $items->sum('stock')],
                    ['Total barang masuk periode ini', $stockIns->sum('quantity')],
                    ['Total barang keluar periode ini', $stockOuts->sum('quantity')],
                    ['Barang stok minimum/habis', $minimumItems->count()],
                ],
            ],
            [
                'title' => 'Data Stok Barang',
                'columns' => ['Nama Barang', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Lokasi'],
                'rows' => $items->map(fn (Item $item) => [
                    $item->name,
                    $item->category?->name ?? '-',
                    $item->unit,
                    $item->stock,
                    $item->minimum_stock,
                    $item->storage_location ?: '-',
                ])->all(),
            ],
            [
                'title' => 'Barang Masuk',
                'columns' => ['Tanggal', 'Barang', 'Kategori', 'Jumlah', 'Satuan', 'Sumber Barang', 'Catatan'],
                'rows' => $stockIns->map(fn (StockIn $record) => [
                    $record->date?->format('d M Y') ?? '-',
                    $record->item?->name ?? '-',
                    $record->item?->category?->name ?? '-',
                    $record->quantity,
                    $record->item?->unit ?? '-',
                    $record->source ?: '-',
                    $record->note ?: '-',
                ])->all(),
            ],
            [
                'title' => 'Barang Keluar',
                'columns' => ['Tanggal', 'Barang', 'Kategori', 'Jumlah', 'Satuan', 'Tujuan', 'Catatan'],
                'rows' => $stockOuts->map(fn (StockOut $record) => [
                    $record->date?->format('d M Y') ?? '-',
                    $record->item?->name ?? '-',
                    $record->item?->category?->name ?? '-',
                    $record->quantity,
                    $record->item?->unit ?? '-',
                    $record->destination ?: '-',
                    $record->note ?: '-',
                ])->all(),
            ],
            [
                'title' => 'Barang Perlu Perhatian',
                'columns' => ['Nama Barang', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Lokasi'],
                'rows' => $minimumItems->sortBy('stock')->map(fn (Item $item) => [
                    $item->name,
                    $item->category?->name ?? '-',
                    $item->unit,
                    $item->stock,
                    $item->minimum_stock,
                    $item->storage_location ?: '-',
                ])->values()->all(),
            ],
        ];

        return [
            'title' => 'Laporan Keseluruhan Inventory',
            'period' => $periodLabel,
            'generated_at' => now()->format('d M Y H:i'),
            'sections' => $sections,
            'narrative' => $this->buildCompleteNarrative($items, $stockIns, $stockOuts, $minimumItems),
        ];
    }

    protected function buildStockNarrative(?int $categoryId): string
    {
        $query = Item::query();

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $totalItems = (clone $query)->count();
        $totalStock = (clone $query)->sum('stock');
        $lowStock = (clone $query)->whereColumn('stock', '<=', 'minimum_stock')->count();

        return "Laporan ini merangkum {$totalItems} jenis barang dengan total stok tersedia {$totalStock}. Terdapat {$lowStock} barang yang berada pada batas stok minimum atau perlu segera diperhatikan.";
    }

    protected function buildMovementNarrative(string $movement, ?string $startDate, ?string $endDate, ?int $categoryId): string
    {
        $model = $movement === 'masuk' ? StockIn::class : StockOut::class;
        $query = $model::query();

        if ($categoryId) {
            $query->whereHas('item', fn ($builder) => $builder->where('category_id', $categoryId));
        }

        if ($startDate) {
            $query->whereDate('date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('date', '<=', $endDate);
        }

        $transactionCount = (clone $query)->count();
        $totalQuantity = (clone $query)->sum('quantity');

        return "Selama periode laporan, tercatat {$transactionCount} transaksi barang {$movement} dengan total kuantitas {$totalQuantity}. Data ini dapat digunakan untuk mengevaluasi pergerakan persediaan dan kebutuhan pengadaan.";
    }

    protected function buildMinimumStockNarrative(?int $categoryId): string
    {
        $query = Item::query()->whereColumn('stock', '<=', 'minimum_stock');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $count = $query->count();

        return "Laporan ini menampilkan {$count} barang yang stoknya sudah sama dengan atau berada di bawah stok minimum. Barang pada daftar ini sebaiknya menjadi prioritas pengecekan dan pengadaan ulang.";
    }

    protected function buildCompleteNarrative($items, $stockIns, $stockOuts, $minimumItems): string
    {
        $totalItems = $items->count();
        $totalStock = $items->sum('stock');
        $totalIn = $stockIns->sum('quantity');
        $totalOut = $stockOuts->sum('quantity');
        $attentionCount = $minimumItems->count();
        $balance = $totalIn - $totalOut;

        return "Secara keseluruhan terdapat {$totalItems} jenis barang dengan total stok tersedia {$totalStock}. Pada periode ini, barang masuk berjumlah {$totalIn} dan barang keluar berjumlah {$totalOut}, sehingga selisih pergerakan periode adalah {$balance}. Terdapat {$attentionCount} barang yang berada pada stok minimum atau habis, sehingga perlu dipantau untuk menjaga ketersediaan operasional hotel.";
    }
}
