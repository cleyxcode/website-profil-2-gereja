<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class CongregationProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'content',
        'image',
        'additional_images',
        'order',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'additional_images' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    // Accessor untuk menampilkan nama type yang user-friendly
    protected function typeLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                'sejarah' => 'Sejarah Jemaat',
                'visi_misi' => 'Visi & Misi',
                'struktur_majelis' => 'Struktur Majelis',
                'info_gereja_lahai_roi' => 'Info Gereja Lahai Roi',
                'info_gereja_irene' => 'Info Gereja Irene',
                'tentang_jemaat' => 'Tentang Jemaat',
                default => $this->type,
            }
        );
    }

    // Scope untuk mendapatkan data yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope berdasarkan tipe
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Scope untuk ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('created_at');
    }
}
