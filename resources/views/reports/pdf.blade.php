<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { text-align: center; margin-bottom: 12px; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 4px; }
        .subtitle { font-size: 12px; color: #4b5563; }
        .meta { margin: 10px 0 16px; display: flex; justify-content: space-between; font-size: 11px; color: #6b7280; }
        .narrative { border: 1px solid #e5e7eb; background: #f9fafb; padding: 8px 10px; margin-bottom: 14px; line-height: 1.5; }
        .section-title { font-size: 13px; font-weight: bold; margin: 16px 0 6px; color: #111827; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 6px 8px; }
        th { background: #f3f4f6; text-align: left; }
        .footer { margin-top: 12px; font-size: 10px; color: #9ca3af; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Sistem Inventory Barang Tahuna Beach Hotel & Resort</div>
        <div class="subtitle">{{ $title }}</div>
    </div>

    <div class="meta">
        <div>Periode: {{ $period }}</div>
        <div>Tanggal Cetak: {{ $generated_at }}</div>
    </div>

    @isset($narrative)
        <div class="narrative">{{ $narrative }}</div>
    @endisset

    @foreach ($sections ?? [['title' => null, 'columns' => $columns, 'rows' => $rows]] as $section)
        @if ($section['title'])
            <div class="section-title">{{ $section['title'] }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    @foreach ($section['columns'] as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($section['rows'] as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($section['columns']) }}" style="text-align:center; padding: 12px;">
                            Tidak ada data untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endforeach

    <div class="footer">
        Laporan dihasilkan otomatis oleh sistem.
    </div>
</body>
</html>
