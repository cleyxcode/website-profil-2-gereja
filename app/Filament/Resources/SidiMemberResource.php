<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SidiMemberResource\Pages;
use App\Models\SidiMember;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class SidiMemberResource extends Resource
{
    protected static ?string $model = SidiMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Anggota Sidi';

    protected static ?string $modelLabel = 'Anggota Sidi';

    protected static ?string $pluralModelLabel = 'Anggota Sidi';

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

                        DatePicker::make('birth_date')
                            ->label('Tanggal Lahir')
                            ->maxDate(now())
                            ->columnSpan(1),

                        TextInput::make('birth_place')
                            ->label('Tempat Lahir')
                            ->maxLength(255)
                            ->columnSpan(1),

                        Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options([
                                'male' => 'Laki-laki',
                                'female' => 'Perempuan',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->rows(3),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Foto Profil')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Foto')
                            ->image()
                            ->directory('sidi-members')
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

                Forms\Components\Section::make('Informasi Sidi')
                    ->schema([
                        DatePicker::make('sidi_date')
                            ->label('Tanggal Sidi')
                            ->required()
                            ->maxDate(now())
                            ->columnSpan(1)
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $set('sidi_year', date('Y', strtotime($state)));
                                }
                            }),

                        TextInput::make('sidi_year')
                            ->label('Tahun Sidi')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(now()->year)
                            ->required()
                            ->columnSpan(1)
                            ->helperText('Akan terisi otomatis dari tanggal sidi'),

                        TextInput::make('sidi_location')
                            ->label('Tempat Pelaksanaan Sidi')
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->placeholder('Contoh: Gereja Lahai Roi, Gereja Irene'),

                        TextInput::make('pastor_name')
                            ->label('Nama Pendeta yang Mensidi')
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->placeholder('Contoh: Pdt. John Doe, S.Th'),
                    ])
                    ->columns(2),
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

                TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male' => 'blue',
                        'female' => 'pink',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                        default => $state,
                    }),

                TextColumn::make('birth_date')
                    ->label('Tanggal Lahir')
                    ->date('d M Y')
                    ->sortable(),


                TextColumn::make('sidi_year')
                    ->label('Tahun Sidi')
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

                TextColumn::make('pastor_name')
                    ->label('Pendeta')
                    ->searchable()
                    ->limit(15)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 15 ? $state : null;
                    }),

                TextColumn::make('sidi_location')
                    ->label('Tempat Sidi')
                    ->limit(15)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 15 ? $state : null;
                    }),
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                    ]),

                SelectFilter::make('sidi_year')
                    ->label('Tahun Sidi')
                    ->options(function () {
                        $years = SidiMember::selectRaw('DISTINCT sidi_year')
                            ->whereNotNull('sidi_year')
                            ->orderBy('sidi_year', 'desc')
                            ->pluck('sidi_year', 'sidi_year')
                            ->toArray();

                        return $years;
                    }),

                Tables\Filters\Filter::make('birth_date')
                    ->form([
                        DatePicker::make('birth_from')
                            ->label('Lahir Dari Tanggal'),
                        DatePicker::make('birth_until')
                            ->label('Lahir Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['birth_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('birth_date', '>=', $date),
                            )
                            ->when(
                                $data['birth_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('birth_date', '<=', $date),
                            );
                    }),

                Tables\Filters\Filter::make('sidi_date')
                    ->form([
                        DatePicker::make('sidi_from')
                            ->label('Sidi Dari Tanggal'),
                        DatePicker::make('sidi_until')
                            ->label('Sidi Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['sidi_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sidi_date', '>=', $date),
                            )
                            ->when(
                                $data['sidi_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sidi_date', '<=', $date),
                            );
                    }),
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
            ->defaultSort('sidi_date', 'desc');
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
            'index' => Pages\ListSidiMembers::route('/'),
            'create' => Pages\CreateSidiMember::route('/create'),
            'view' => Pages\ViewSidiMember::route('/{record}'),
            'edit' => Pages\EditSidiMember::route('/{record}/edit'),
        ];
    }
}
