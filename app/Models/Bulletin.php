<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Bulletin extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'original_filename',
        'file_size',
        'type',
        'church',
        'status',
        'bulletin_date',
        'published_at',
    ];

    protected $casts = [
        'bulletin_date' => 'date',
        'published_at' => 'datetime',
    ];

    // Accessor untuk mendapatkan nama tipe yang dapat dibaca
    public function getTypeNameAttribute(): string
    {
        return match($this->type) {
            'warta' => 'Warta Jemaat',
            'tata_ibadah' => 'Tata Ibadah',
            default => $this->type,
        };
    }

    // Accessor untuk mendapatkan nama gereja yang dapat dibaca
    public function getChurchNameAttribute(): string
    {
        return match($this->church) {
            'lahai_roi' => 'Gereja Lahai Roi',
            'irene' => 'Gereja Irene',
            'gabungan' => 'Gabungan',
            default => $this->church,
        };
    }

    // Accessor untuk mendapatkan nama status yang dapat dibaca
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'published' => 'Dipublikasi',
            'draft' => 'Draft',
            default => $this->status,
        };
    }

    // Accessor untuk mendapatkan ukuran file yang dapat dibaca
    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Accessor untuk mendapatkan URL download file
    public function getDownloadUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    // Scope untuk filter berdasarkan tipe
    public function scopeWarta($query)
    {
        return $query->where('type', 'warta');
    }

    public function scopeTataIbadah($query)
    {
        return $query->where('type', 'tata_ibadah');
    }

    // Scope untuk filter berdasarkan status
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // Boot method untuk handle events
    protected static function boot()
    {
        parent::boot();

        // Set published_at ketika status berubah menjadi published
        static::updating(function ($bulletin) {
            if ($bulletin->isDirty('status') && $bulletin->status === 'published' && !$bulletin->published_at) {
                $bulletin->published_at = now();
            }
        });

        // Hapus file ketika record dihapus
        static::deleting(function ($bulletin) {
            if ($bulletin->file_path && Storage::exists($bulletin->file_path)) {
                Storage::delete($bulletin->file_path);
            }
        });
    }
}
