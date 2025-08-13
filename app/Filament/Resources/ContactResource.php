<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Kontak Gereja';

    protected static ?string $modelLabel = 'Kontak Gereja';

    protected static ?string $pluralModelLabel = 'Kontak Gereja';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Gereja')
                    ->schema([
                        TextInput::make('church_name')
                            ->label('Nama Gereja')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Gereja Lahai Roi')
                            ->columnSpanFull(),

                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->maxLength(1000)
                            ->rows(4)
                            ->placeholder('Masukkan alamat lengkap gereja...')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Informasi Kontak')
                    ->schema([
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('Contoh: 0812-3456-7890')
                            ->helperText('Format: 08xx-xxxx-xxxx')
                            ->columnSpan(1),

                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('Contoh: 0812-3456-7890')
                            ->helperText('Format: 08xx-xxxx-xxxx')
                            ->columnSpan(1),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255)
                            ->placeholder('Contoh: info@gereja.com')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Google Maps')
                    ->schema([
                        Textarea::make('google_maps_embed')
                            ->label('Kode Embed Google Maps')
                            ->maxLength(2000)
                            ->rows(6)
                            ->placeholder('Paste kode embed dari Google Maps di sini...')
                            ->helperText('Cara: Buka Google Maps → Pilih lokasi → Share → Embed a map → Copy HTML')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('church_name')
                    ->label('Nama Gereja')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('address')
                    ->label('Alamat')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor telepon berhasil disalin')
                    ->icon('heroicon-m-phone'),

                TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor WhatsApp berhasil disalin')
                    ->icon('heroicon-m-chat-bubble-oval-left-ellipsis')
                    ->color('success'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email berhasil disalin')
                    ->icon('heroicon-m-envelope'),

                IconColumn::make('google_maps_embed')
                    ->label('Maps')
                    ->boolean()
                    ->trueIcon('heroicon-o-map-pin')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->tooltip(fn ($record) => $record->google_maps_embed ? 'Google Maps tersedia' : 'Google Maps belum diatur'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('has_phone')
                    ->label('Memiliki Telepon')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('phone')),

                Tables\Filters\Filter::make('has_whatsapp')
                    ->label('Memiliki WhatsApp')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('whatsapp')),

                Tables\Filters\Filter::make('has_email')
                    ->label('Memiliki Email')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('email')),

                Tables\Filters\Filter::make('has_maps')
                    ->label('Memiliki Google Maps')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('google_maps_embed')),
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
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada kontak gereja')
            ->emptyStateDescription('Mulai dengan menambahkan informasi kontak gereja.')
            ->emptyStateIcon('heroicon-o-phone');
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
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'view' => Pages\ViewContact::route('/{record}'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
