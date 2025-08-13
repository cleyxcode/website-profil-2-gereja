<?php

namespace App\Filament\Resources\BulletinResource\Pages;

use App\Filament\Resources\BulletinResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Actions as InfolistActions;
use Filament\Infolists\Components\Actions\Action;
use Illuminate\Support\Facades\Storage;

class ViewBulletin extends ViewRecord
{
    protected static string $resource = BulletinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Bulletin')
                    ->schema([
                        TextEntry::make('title')
                            ->label('Judul'),

                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->markdown(),

                        TextEntry::make('type_name')
                            ->label('Tipe')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Warta Jemaat' => 'success',
                                'Tata Ibadah' => 'info',
                                default => 'gray',
                            }),

                        TextEntry::make('church_name')
                            ->label('Gereja')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Gereja Lahai Roi' => 'success',
                                'Gereja Irene' => 'info',
                                'Gabungan' => 'warning',
                                default => 'gray',
                            }),

                        TextEntry::make('bulletin_date')
                            ->label('Tanggal Bulletin')
                            ->date('d/m/Y'),

                        TextEntry::make('status_name')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Dipublikasi' => 'success',
                                'Draft' => 'gray',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Section::make('Informasi File')
                    ->schema([
                        TextEntry::make('original_filename')
                            ->label('Nama File'),

                        TextEntry::make('file_size_human')
                            ->label('Ukuran File'),

                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('published_at')
                            ->label('Dipublikasi')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Belum dipublikasi'),
                    ])
                    ->columns(2),

                Section::make('Aksi File')
                    ->schema([
                        InfolistActions::make([
                            Action::make('download')
                                ->label('Download File')
                                ->icon('heroicon-o-arrow-down-tray')
                                ->color('success')
                                ->url(fn ($record) => Storage::url($record->file_path))
                                ->openUrlInNewTab(),
                        ]),
                    ]),
            ]);
    }
}
