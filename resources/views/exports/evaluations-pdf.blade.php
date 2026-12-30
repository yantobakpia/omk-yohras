<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Masukan dan Evaluasi</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1a3026; margin: 0; }
        header { border-bottom: 2px solid #344d3b; padding-bottom: 8px; margin-bottom: 12px; }
        h1 { font-size: 15px; margin: 0 0 2px; }
        .muted { color: #6b7a72; font-size: 8px; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary td { padding: 4px 6px; border: 1px solid #cfd8d2; vertical-align: top; }
        .summary .label { background: #f2f4f0; font-weight: bold; width: 22%; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #344d3b; color: #fff; text-align: left; padding: 5px; font-size: 8px; }
        table.data td { border-bottom: 1px solid #dfe5e0; padding: 5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f7f8f6; }
        .num { text-align: center; width: 4%; }
        footer { position: fixed; bottom: -10px; left: 0; right: 0; font-size: 7px; color: #6b7a72; text-align: right; }
    </style>
</head>
<body>
    <header>
        <h1>Rekap Masukan dan Evaluasi OMK</h1>
        <p class="muted">Dicetak {{ $printedAt }} &middot; {{ $rows->count() }} masukan</p>
    </header>

    <table class="summary">
        <tr>
            <td class="label">Total masukan</td>
            <td>{{ $summary['total'] }}</td>
            <td class="label">Rata-rata penilaian</td>
            <td>{{ $summary['average'] !== null ? $summary['average'].' dari 5' : 'Belum ada nilai' }}</td>
        </tr>
        <tr>
            <td class="label">Per kategori</td>
            <td colspan="3">
                @forelse ($summary['per_category'] as $label => $total)
                    {{ $label }}: {{ $total }}@if (! $loop->last) &middot; @endif
                @empty
                    -
                @endforelse
            </td>
        </tr>
        <tr>
            <td class="label">Per status</td>
            <td colspan="3">
                @forelse ($summary['per_status'] as $label => $total)
                    {{ $label }}: {{ $total }}@if (! $loop->last) &middot; @endif
                @empty
                    -
                @endforelse
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="num">No</th>
                @foreach ($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td class="num">{{ $index + 1 }}</td>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" class="muted">Belum ada masukan pada rentang ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer>Dibuat otomatis oleh panel admin OMK</footer>
</body>
</html>
