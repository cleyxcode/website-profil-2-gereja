<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class MajelisMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'photo',
        'description',
        'start_date',
        'end_date',
        'status',
        'order',
        'church_category',
        'contact_info',
    ];

    protected $casts = [
        'contact_info' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Accessor untuk menampilkan nama posisi yang user-friendly
    protected function positionLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->position) {
                'ketua' => 'Ketua Majelis',
                'wakil_ketua' => 'Wakil Ketua',
                'sekretaris' => 'Sekretaris',
                'bendahara' => 'Bendahara',
                'anggota' => 'Anggota Majelis',
                'pendeta' => 'Pendeta',
                'penatua' => 'Penatua',
                'diaken' => 'Diaken',
                default => $this->position,
            }
        );
    }

    // Accessor untuk kategori gereja
    protected function churchCategoryLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->church_category) {
                'lahai_roi' => 'Lahai Roi',
                'irene' => 'Irene',
                'gabungan' => 'Gabungan',
                default => $this->church_category,
            }
        );
    }

    // Accessor untuk status
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'active' => 'Aktif',
                'inactive' => 'Tidak Aktif',
                default => $this->status,
            }
        );
    }

    // Accessor untuk menghitung masa jabatan
    protected function tenureDuration(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->start_date) return null;

                $endDate = $this->end_date ?? now();
                $years = $this->start_date->diffInYears($endDate);
                $months = $this->start_date->diffInMonths($endDate) % 12;

                if ($years > 0) {
                    return $years . ' tahun' . ($months > 0 ? ' ' . $months . ' bulan' : '');
                }

                return $months . ' bulan';
            }
        );
    }

    // Scope untuk mendapatkan data yang aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope berdasarkan kategori gereja
    public function scopeOfChurch($query, $category)
    {
        return $query->where('church_category', $category);
    }

    // Scope untuk ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    // Scope berdasarkan jabatan
    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }
}
