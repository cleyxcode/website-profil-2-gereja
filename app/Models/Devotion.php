<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Devotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'bible_verse',
        'content',
        'prayer',
        'devotion_date',
        'status',
    ];

    protected $casts = [
        'devotion_date' => 'date',
    ];

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'draft' => 'Draft',
            'published' => 'Terbit',
            default => $this->status,
        };
    }

    public function getFormattedDevotionDateAttribute()
    {
        return $this->devotion_date->format('d F Y');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('devotion_date', $date);
    }

    public function scopeCurrentMonth($query)
    {
        return $query->whereMonth('devotion_date', now()->month)
                    ->whereYear('devotion_date', now()->year);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('devotion_date', '>=', now()->toDateString());
    }

    // Cek apakah sudah ada renungan untuk tanggal tertentu
    public static function existsForDate($date)
    {
        return self::where('devotion_date', $date)->exists();
    }

    // Mendapatkan renungan hari ini
    public static function today()
    {
        return self::where('devotion_date', now()->toDateString())
                   ->where('status', 'published')
                   ->first();
    }
}
