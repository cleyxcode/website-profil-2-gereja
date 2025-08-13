<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DevotionResource\Pages;
use App\Models\Devotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Grid;
use Filament\Notifications\Notification;

class DevotionResource extends Resource
{
    protected static ?string $model = Devotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Renungan Harian (SHK)';

    protected static ?string $modelLabel = 'Renungan';

    protected static ?string $pluralModelLabel = 'Renungan Harian (SHK)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Renungan')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Renungan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        DatePicker::make('devotion_date')
                            ->label('Tanggal Tayang')
                            ->required()
                            ->native(false)
                            ->closeOnDateSelection()
                            ->default(now())
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Sudah ada renungan untuk tanggal ini. Silakan pilih tanggal lain.',
                            ]),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Terbit',
                            ])
                            ->required()
                            ->default('draft'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Konten Renungan')
                    ->schema([
                        Textarea::make('bible_verse')
                            ->label('Ayat Alkitab')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Contoh: "Sebab Allah begitu mengasihi dunia ini, sehingga Ia telah mengaruniakan Anak-Nya yang tunggal..." - Yohanes 3:16'),

                        RichEditor::make('content')
                            ->label('Isi Renungan')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'link',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'paragraph',
                                'undo',
                                'redo',
                            ]),

                        Textarea::make('prayer')
                            ->label('Doa (Opsional)')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Doa penutup untuk renungan ini...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('devotion_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 40) {
                            return null;
                        }
                        return $state;
                    }),

                TextColumn::make('bible_verse')
                    ->label('Ayat Alkitab')
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                        default => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                    ]),

                Filter::make('devotion_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('devotion_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('devotion_date', '<=', $date),
                            );
                    }),

                Filter::make('current_month')
                    ->label('Bulan Ini')
                    ->query(fn (Builder $query): Builder => $query->currentMonth()),

                Filter::make('upcoming')
                    ->label('Akan Datang')
                    ->query(fn (Builder $query): Builder => $query->upcoming()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

                Tables\Actions\Action::make('duplicate')
                    ->label('Duplikasi')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->action(function (Devotion $record): void {
                        $newDevotion = $record->replicate();
                        $newDevotion->devotion_date = now()->addDay();
                        $newDevotion->status = 'draft';
                        $newDevotion->title = $record->title . ' (Copy)';
                        $newDevotion->save();

                        Notification::make()
                            ->title('Renungan berhasil diduplikasi')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('publish')
                        ->label('Terbitkan')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(function ($records): void {
                            foreach ($records as $record) {
                                $record->update(['status' => 'published']);
                            }

                            Notification::make()
                                ->title('Renungan berhasil diterbitkan')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('draft')
                        ->label('Jadikan Draft')
                        ->icon('heroicon-o-eye-slash')
                        ->color('gray')
                        ->action(function ($records): void {
                            foreach ($records as $record) {
                                $record->update(['status' => 'draft']);
                            }

                            Notification::make()
                                ->title('Renungan berhasil dijadikan draft')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('devotion_date', 'desc');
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
            'index' => Pages\ListDevotions::route('/'),
            'create' => Pages\CreateDevotion::route('/create'),
            'edit' => Pages\EditDevotion::route('/{record}/edit'),
        ];
    }
}
