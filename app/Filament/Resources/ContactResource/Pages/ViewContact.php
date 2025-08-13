<?php

// File: app/Filament/Resources/ContactResource/Pages/ViewContact.php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Resources\ContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewContact extends ViewRecord
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit')
                ->icon('heroicon-o-pencil-square'),
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->icon('heroicon-o-trash'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Gereja')
                    ->schema([
                        Infolists\Components\TextEntry::make('church_name')
                            ->label('Nama Gereja')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('address')
                            ->label('Alamat')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Informasi Kontak')
                    ->schema([
                        Infolists\Components\TextEntry::make('phone')
                            ->label('Telepon')
                            ->icon('heroicon-m-phone')
                            ->copyable()
                            ->url(fn ($record) => $record->phone_link)
                            ->openUrlInNewTab(false),

                        Infolists\Components\TextEntry::make('whatsapp')
                            ->label('WhatsApp')
                            ->icon('heroicon-m-chat-bubble-oval-left-ellipsis')
                            ->copyable()
                            ->url(fn ($record) => $record->whatsapp_link)
                            ->openUrlInNewTab()
                            ->color('success'),

                        Infolists\Components\TextEntry::make('email')
                            ->label('Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->url(fn ($record) => $record->email_link)
                            ->openUrlInNewTab(false),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Google Maps')
                    ->schema([
                        Infolists\Components\TextEntry::make('google_maps_embed')
                            ->label('Status Google Maps')
                            ->formatStateUsing(fn ($state) => $state ? 'Tersedia' : 'Belum diatur')
                            ->badge()
                            ->color(fn ($state) => $state ? 'success' : 'gray')
                            ->icon(fn ($state) => $state ? 'heroicon-o-map-pin' : 'heroicon-o-x-mark'),

                        Infolists\Components\ViewEntry::make('google_maps_preview')
                            ->label('Preview Maps')
                            ->view('filament.infolists.google-maps-preview')
                            ->visible(fn ($record) => $record->has_google_maps),
                    ])
                    ->collapsible()
                    ->collapsed(fn ($record) => !$record->has_google_maps),
            ]);
    }
}
