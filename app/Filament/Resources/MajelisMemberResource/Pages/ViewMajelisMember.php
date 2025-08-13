<?php

namespace App\Filament\Resources\MajelisMemberResource\Pages;

use App\Filament\Resources\MajelisMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms;
use Filament\Forms\Form;

class ViewMajelisMember extends ViewRecord
{
    protected static string $resource = MajelisMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Personal')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->disabled(),

                        Forms\Components\TextInput::make('position')
                            ->label('Jabatan')
                            ->disabled()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'pendeta' => 'Pendeta',
                                'ketua' => 'Ketua Majelis',
                                'wakil_ketua' => 'Wakil Ketua',
                                'sekretaris' => 'Sekretaris',
                                'bendahara' => 'Bendahara',
                                'penatua' => 'Penatua',
                                'diaken' => 'Diaken',
                                'anggota' => 'Anggota Majelis',
                                default => $state,
                            }),

                        Forms\Components\TextInput::make('church_category')
                            ->label('Kategori Gereja')
                            ->disabled()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'lahai_roi' => 'Lahai Roi',
                                'irene' => 'Irene',
                                'gabungan' => 'Gabungan',
                                default => $state,
                            }),

                        Forms\Components\TextInput::make('status')
                            ->label('Status')
                            ->disabled()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'active' => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                                default => $state,
                            }),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Foto Profil')
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->label('Foto')
                            ->disabled(),
                    ]),

                Forms\Components\Section::make('Masa Jabatan')
                    ->schema([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai Jabatan')
                            ->disabled(),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Berakhir Jabatan')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Deskripsi & Kontak')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi/Biodata Singkat')
                            ->disabled(),

                        Forms\Components\KeyValue::make('contact_info')
                            ->label('Informasi Kontak')
                            ->disabled(),
                    ]),
            ]);
    }
}
