<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CongregationProfileResource\Pages;
use App\Models\CongregationProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class CongregationProfileResource extends Resource
{
    protected static ?string $model = CongregationProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Profil Jemaat';

    protected static ?string $modelLabel = 'Profil Jemaat';

    protected static ?string $pluralModelLabel = 'Profil Jemaat';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Select::make('type')
                            ->label('Tipe Profil')
                            ->options([
                                'sejarah' => 'Sejarah Jemaat GPM Souhuru',
                                'visi_misi' => 'Visi & Misi',
                                'struktur_majelis' => 'Struktur Majelis Jemaat',
                                'info_gereja_lahai_roi' => 'Info Gereja Lahai Roi',
                                'info_gereja_irene' => 'Info Gereja Irene',
                                'tentang_jemaat' => 'Tentang Jemaat',
                            ])
                            ->required()
                            ->reactive()
                            ->columnSpan(1),

                        TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Konten')
                    ->schema([
                        RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'h4',
                                'paragraph',
                                'undo',
                                'redo',
                            ]),
                    ]),

                Forms\Components\Section::make('Media & Gambar')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar Utama')
                            ->image()
                            ->directory('congregation-profiles')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->columnSpanFull(),

                        FileUpload::make('additional_images')
                            ->label('Gambar Tambahan')
                            ->image()
                            ->multiple()
                            ->directory('congregation-profiles/additional')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->maxFiles(10)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->columnSpanFull()
                            ->helperText('Upload gambar tambahan untuk melengkapi profil (maksimal 10 gambar)'),
                    ]),

                Forms\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        KeyValue::make('metadata')
                            ->label('Data Tambahan')
                            ->keyLabel('Kunci')
                            ->valueLabel('Nilai')
                            ->columnSpanFull()
                            ->helperText('Contoh: alamat, telepon, email, koordinat, dll.')
                            ->default([
                                'alamat' => '',
                                'telepon' => '',
                                'email' => '',
                            ]),
                    ])
                    ->visible(fn (callable $get) => in_array($get('type'), ['info_gereja_lahai_roi', 'info_gereja_irene'])),

                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Nonaktifkan untuk menyembunyikan dari tampilan publik'),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->size(60)
                    ->defaultImageUrl(url('/images/no-image.png')),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sejarah' => 'info',
                        'visi_misi' => 'success',
                        'struktur_majelis' => 'warning',
                        'info_gereja_lahai_roi' => 'primary',
                        'info_gereja_irene' => 'secondary',
                        'tentang_jemaat' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sejarah' => 'Sejarah',
                        'visi_misi' => 'Visi & Misi',
                        'struktur_majelis' => 'Struktur Majelis',
                        'info_gereja_lahai_roi' => 'Gereja Lahai Roi',
                        'info_gereja_irene' => 'Gereja Irene',
                        'tentang_jemaat' => 'Tentang Jemaat',
                        default => $state,
                    }),

                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                BooleanColumn::make('is_active')
                    ->label('Status')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Profil')
                    ->options([
                        'sejarah' => 'Sejarah Jemaat',
                        'visi_misi' => 'Visi & Misi',
                        'struktur_majelis' => 'Struktur Majelis',
                        'info_gereja_lahai_roi' => 'Gereja Lahai Roi',
                        'info_gereja_irene' => 'Gereja Irene',
                        'tentang_jemaat' => 'Tentang Jemaat',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif'),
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
            'index' => Pages\ListCongregationProfiles::route('/'),
            'create' => Pages\CreateCongregationProfile::route('/create'),
            'view' => Pages\ViewCongregationProfile::route('/{record}'),
            'edit' => Pages\EditCongregationProfile::route('/{record}/edit'),
        ];
    }
}
