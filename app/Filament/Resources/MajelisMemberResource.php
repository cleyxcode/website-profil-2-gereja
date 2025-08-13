<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MajelisMemberResource\Pages;
use App\Models\MajelisMember;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\KeyValue;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class MajelisMemberResource extends Resource
{

    protected static ?string $model = MajelisMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Foto Majelis';

    protected static ?string $modelLabel = 'Anggota Majelis';

    protected static ?string $pluralModelLabel = 'Foto Majelis';

    protected static ?string $navigationGroup = 'Manajemen Konten';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Personal')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Select::make('position')
                            ->label('Jabatan')
                            ->options([
                                'pendeta' => 'Pendeta',
                                'ketua' => 'Ketua Majelis',
                                'wakil_ketua' => 'Wakil Ketua',
                                'sekretaris' => 'Sekretaris',
                                'bendahara' => 'Bendahara',
                                'penatua' => 'Penatua',
                                'diaken' => 'Diaken',
                                'anggota' => 'Anggota Majelis',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Select::make('church_category')
                            ->label('Kategori Gereja')
                            ->options([
                                'lahai_roi' => 'Lahai Roi',
                                'irene' => 'Irene',
                                'gabungan' => 'Gabungan',
                            ])
                            ->required()
                            ->default('gabungan')
                            ->columnSpan(1),

                        TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->columnSpan(1),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                            ])
                            ->required()
                            ->default('active')
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Foto Profil')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Foto')
                            ->image()
                            ->directory('majelis-members')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('3:4')
                            ->imageResizeTargetWidth('300')
                            ->imageResizeTargetHeight('400')
                            ->columnSpanFull()
                            ->helperText('Upload foto dengan rasio 3:4 untuk hasil terbaik'),
                    ]),

                Forms\Components\Section::make('Masa Jabatan')
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai Jabatan')
                            ->columnSpan(1),

                        DatePicker::make('end_date')
                            ->label('Tanggal Berakhir Jabatan')
                            ->columnSpan(1)
                            ->helperText('Kosongkan jika masih aktif'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Deskripsi & Kontak')
                    ->schema([
                        Textarea::make('description')
                            ->label('Deskripsi/Biodata Singkat')
                            ->maxLength(500)
                            ->columnSpanFull(),

                        KeyValue::make('contact_info')
                            ->label('Informasi Kontak')
                            ->keyLabel('Jenis Kontak')
                            ->valueLabel('Detail Kontak')
                            ->columnSpanFull()
                            ->helperText('Contoh: telepon, email, alamat')
                            ->default([
                                'telepon' => '',
                                'email' => '',
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->size(80)
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png')),

                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('position')
                    ->label('Jabatan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pendeta' => 'danger',
                        'ketua' => 'success',
                        'wakil_ketua' => 'info',
                        'sekretaris' => 'warning',
                        'bendahara' => 'primary',
                        'penatua' => 'secondary',
                        'diaken' => 'gray',
                        'anggota' => 'slate',
                        default => 'gray',
                    })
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

                TextColumn::make('church_category')
                    ->label('Gereja')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lahai_roi' => 'success',
                        'irene' => 'info',
                        'gabungan' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lahai_roi' => 'Lahai Roi',
                        'irene' => 'Irene',
                        'gabungan' => 'Gabungan',
                        default => $state,
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        default => $state,
                    }),

                TextColumn::make('start_date')
                    ->label('Mulai Jabatan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('position')
                    ->label('Jabatan')
                    ->options([
                        'pendeta' => 'Pendeta',
                        'ketua' => 'Ketua Majelis',
                        'wakil_ketua' => 'Wakil Ketua',
                        'sekretaris' => 'Sekretaris',
                        'bendahara' => 'Bendahara',
                        'penatua' => 'Penatua',
                        'diaken' => 'Diaken',
                        'anggota' => 'Anggota Majelis',
                    ]),

                SelectFilter::make('church_category')
                    ->label('Kategori Gereja')
                    ->options([
                        'lahai_roi' => 'Lahai Roi',
                        'irene' => 'Irene',
                        'gabungan' => 'Gabungan',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMajelisMembers::route('/'),
            'create' => Pages\CreateMajelisMember::route('/create'),
            'view' => Pages\ViewMajelisMember::route('/{record}'),
            'edit' => Pages\EditMajelisMember::route('/{record}/edit'),
        ];
    }
}
