<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'images',
        'category',
        'status',
        'event_date',
    ];

    protected $casts = [
        'images' => 'array',
        'event_date' => 'date',
    ];

    // Accessor untuk mendapatkan nama kategori yang lebih readable
    protected function categoryName(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => match($attributes['category']) {
                'lahai_roi' => 'Gereja Lahai Roi',
                'irene' => 'Gereja Irene',
                'gabungan' => 'Gabungan',
                default => $attributes['category'],
            },
        );
    }

    // Accessor untuk mendapatkan status yang lebih readable
    protected function statusName(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => match($attributes['status']) {
                'draft' => 'Draft',
                'published' => 'Dipublikasi',
                default => $attributes['status'],
            },
        );
    }

    // Scope untuk filter berdasarkan kategori
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Scope untuk filter berdasarkan status
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope untuk filter berdasarkan status draft
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // Method untuk mendapatkan gambar pertama sebagai thumbnail
    public function getFirstImageAttribute()
    {
        return $this->images ? $this->images[0] : null;
    }

    // Method untuk menghitung jumlah gambar
    public function getImagesCountAttribute()
    {
        return $this->images ? count($this->images) : 0;
    }
    // Di model Gallery, pastikan method byCategory sudah ada
public function scopeByCategory($query, $category)
{
    return $query->where('category', $category);
}

// Dan pastikan method search sudah ada untuk controller index
public function scopeSearch($query, $search)
{
    return $query->where('title', 'like', '%' . $search . '%')
                 ->orWhere('description', 'like', '%' . $search . '%');
}
}
