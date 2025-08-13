<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class SidiMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo',
        'birth_date',
        'birth_place',
        'gender',
        'address',
        'sidi_date',
        'sidi_location',
        'pastor_name',
        'sidi_year',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'sidi_date' => 'date',
        'sidi_year' => 'integer',
    ];

    /**
     * Get the formatted gender attribute
     */
    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'Laki-laki',
            'female' => 'Perempuan',
            default => $this->gender,
        };
    }

    /**
     * Get the age of the member
     */
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    /**
     * Scope to filter by sidi year
     */
    public function scopeBySidiYear($query, $year)
    {
        return $query->where('sidi_year', $year);
    }

    /**
     * Scope to filter by gender
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Get the photo URL with fallback
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/default-avatar.png');
    }
}
