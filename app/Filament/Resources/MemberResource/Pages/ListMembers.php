<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use App\Models\Member;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportExcel')
                ->label('Unduh Excel')
                ->icon('heroicon-o-table-cells')
                ->action(fn (): BinaryFileResponse => $this->exportExcel())
                ->visible(fn (): bool => Auth::user()?->can('export', Member::class) ?? false),
            Actions\CreateAction::make()->label('Tambah anggota'),
        ];
    }

    protected function exportExcel(): BinaryFileResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'omk-anggota-');

        if ($path === false) {
            throw new RuntimeException('Tidak dapat menyiapkan file Excel anggota.');
        }

        $writer = new Writer;

        try {
            $writer->openToFile($path);
            $writer->addRow(Row::fromValues([
                'Nama lengkap',
                'Asal lingkungan',
                'Jenis kelamin',
                'Tanggal lahir',
                'Usia',
                'WhatsApp anggota',
                'Nama orang tua / wali',
                'WhatsApp orang tua / wali',
                'Alamat',
                'Status keanggotaan',
                'Catatan internal',
            ]));

            $this->getTableQueryForExport()
                ->with('neighborhood')
                ->chunk(500, function ($members) use ($writer): void {
                    foreach ($members as $member) {
                        $writer->addRow(Row::fromValues([
                            $member->full_name,
                            $member->neighborhood?->name ?? '-',
                            $member->gender?->label() ?? '-',
                            $member->birth_date?->format('d/m/Y') ?? '-',
                            $member->birth_date ? $member->age : '-',
                            $member->whatsapp_number ?? '',
                            $member->parent_name ?? '',
                            $member->parent_whatsapp_number ?? '',
                            $member->address ?? '',
                            $member->status?->label() ?? '-',
                            $member->notes ?? '',
                        ]));
                    }
                });

            $writer->close();
        } catch (Throwable $exception) {
            try {
                $writer->close();
            } catch (Throwable $closeException) {
                report($closeException);
            }

            if (is_file($path) && ! unlink($path)) {
                report(new RuntimeException('Tidak dapat menghapus file Excel anggota yang gagal dibuat.'));
            }

            throw $exception;
        }

        return response()
            ->download(
                $path,
                'data-anggota.xlsx',
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            )
            ->deleteFileAfterSend(true);
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ]),
            ]);
    }
}
