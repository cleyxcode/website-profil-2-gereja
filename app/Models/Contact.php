<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'church_name',
        'address',
        'phone',
        'whatsapp',
        'email',
        'google_maps_embed',
    ];

    /**
     * Get formatted phone number for display
     */
    public function getFormattedPhoneAttribute(): ?string
    {
        if (!$this->phone) return null;

        // Format phone number (contoh: 0812-3456-7890)
        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }

        return $this->phone;
    }

    /**
     * Get WhatsApp link
     */
    public function getWhatsappLinkAttribute(): ?string
    {
        if (!$this->whatsapp) return null;

        $whatsapp = preg_replace('/[^0-9]/', '', $this->whatsapp);

        // Convert to international format
        if (substr($whatsapp, 0, 1) === '0') {
            $whatsapp = '62' . substr($whatsapp, 1);
        }

        return 'https://wa.me/' . $whatsapp;
    }

    /**
     * Get phone link for calling
     */
    public function getPhoneLinkAttribute(): ?string
    {
        if (!$this->phone) return null;

        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        return 'tel:' . $phone;
    }

    /**
     * Get email link
     */
    public function getEmailLinkAttribute(): ?string
    {
        if (!$this->email) return null;

        return 'mailto:' . $this->email;
    }

    /**
     * Check if Google Maps embed is available
     */
    public function hasGoogleMapsAttribute(): bool
    {
        return !empty($this->google_maps_embed);
    }

    /**
     * Get clean Google Maps embed code
     */
    public function getCleanGoogleMapsEmbedAttribute(): ?string
    {
        if (!$this->google_maps_embed) return null;

        // Ensure the embed code is safe
        return strip_tags($this->google_maps_embed, '<iframe>');
    }
}
