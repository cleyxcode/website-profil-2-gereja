<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BulletinResource\Pages;
use App\Models\Bulletin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\Action;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Storage;

class BulletinResource extends Resource
{
    protected static ?string $model = Bulletin::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'upload warta';

    protected static ?string $modelLabel = 'upload warta';

    protected static ?string $pluralModelLabel = 'upload warta';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi data warta jemaat dan tata ibadah')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Bulletin')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        Select::make('type')
                            ->label('Tipe data')
                            ->options([
                                'warta' => 'Warta Jemaat',
                                'tata_ibadah' => 'Tata Ibadah',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Select::make('church')
                            ->label('Gereja')
                            ->options([
                                'lahai_roi' => 'Gereja Lahai Roi',
                                'irene' => 'Gereja Irene',
                                'gabungan' => 'Gabungan',
                            ])
                            ->default('gabungan')
                            ->required()
                            ->columnSpan(1),

                        DatePicker::make('bulletin_date')
                            ->label('Tanggal Bulletin')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->format('Y-m-d')
                            ->columnSpan(1),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Dipublikasi',
                            ])
                            ->default('draft')
                            ->required()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('File Bulletin')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Upload File')
                            ->required()
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(10240) // 10MB
                            ->directory('bulletins')
                            ->visibility('public')
                            ->preserveFilenames()
                            ->columnSpanFull()
                            ->helperText('Format yang didukung: PDF, DOC, DOCX. Maksimal 10MB')
                            ->afterStateUpdated(function ($state, $set, $get) {
                                if ($state) {
                                    // Set original filename dan file size
                                    $file = $state;
                                    if ($file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                        $set('original_filename', $file->getClientOriginalName());
                                        $set('file_size', $file->getSize());
                                    }
                                }
                            }),

                        Forms\Components\Hidden::make('original_filename'),
                        Forms\Components\Hidden::make('file_size'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->wrap(),

                TextColumn::make('type_name')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Warta Jemaat' => 'success',
                        'Tata Ibadah' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('church_name')
                    ->label('Gereja')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Gereja Lahai Roi' => 'success',
                        'Gereja Irene' => 'info',
                        'Gabungan' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('bulletin_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('original_filename')
                    ->label('File')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    }),

                TextColumn::make('file_size_human')
                    ->label('Ukuran')
                    ->alignCenter(),

                TextColumn::make('status_name')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Dipublikasi' => 'success',
                        'Draft' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('published_at')
                    ->label('Dipublikasi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'warta' => 'Warta Jemaat',
                        'tata_ibadah' => 'Tata Ibadah',
                    ]),

                SelectFilter::make('church')
                    ->label('Gereja')
                    ->options([
                        'lahai_roi' => 'Gereja Lahai Roi',
                        'irene' => 'Gereja Irene',
                        'gabungan' => 'Gabungan',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Dipublikasi',
                    ]),
            ])
            ->actions([
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->url(fn (Bulletin $record): string => Storage::url($record->file_path))
                    ->openUrlInNewTab(),

                Tables\Actions\ViewAction::make()
                    ->label('Lihat'),

                Tables\Actions\EditAction::make()
                    ->label('Edit'),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('bulletin_date', 'desc')
            ->emptyStateHeading('Belum Ada Warta atau Tata ibadah')
            ->emptyStateDescription('Mulai dengan membuat bulletin pertama untuk jemaat.')
            ->emptyStateIcon('heroicon-o-document-text');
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
            'index' => Pages\ListBulletins::route('/'),
            'create' => Pages\CreateBulletin::route('/create'),
            'view' => Pages\ViewBulletin::route('/{record}'),
            'edit' => Pages\EditBulletin::route('/{record}/edit'),
        ];
    }
}
