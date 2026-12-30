<?php

namespace App\Filament\Resources\EvaluationResource\Pages;

use App\Filament\Resources\EvaluationResource;
use App\Support\EvaluationExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListEvaluations extends ListRecords
{
    protected static string $resource = EvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Unduh PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->exportPdf()),
            Action::make('exportExcel')
                ->label('Unduh Excel')
                ->icon('heroicon-o-table-cells')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->exportCsv()),
        ];
    }

    protected function exportQuery(): Builder
    {
        $query = $this->getFilteredTableQuery();

        if ($column = $this->getTableSortColumn()) {
            $query->reorder($column, $this->getTableSortDirection() ?: 'asc');
        }

        return $query;
    }

    protected function exportPdf(): StreamedResponse
    {
        $query = $this->exportQuery();

        $pdf = Pdf::loadView('exports.evaluations-pdf', [
            'columns' => EvaluationExport::COLUMNS,
            'rows' => EvaluationExport::rows($query),
            'summary' => EvaluationExport::summary($query),
            'printedAt' => now()->translatedFormat('d F Y H:i'),
        ])->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print $pdf->output(),
            EvaluationExport::filename('pdf'),
            ['Content-Type' => 'application/pdf'],
        );
    }

    protected function exportCsv(): StreamedResponse
    {
        $rows = EvaluationExport::rows($this->exportQuery());

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'wb');
            // BOM agar Excel membaca UTF-8 dengan benar.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, EvaluationExport::COLUMNS, ';');

            foreach ($rows as $row) {
                fputcsv($handle, $row, ';');
            }

            fclose($handle);
        }, EvaluationExport::filename('csv'), ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
