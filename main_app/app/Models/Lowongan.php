<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasUuids;

    public const JENIS = ['Penuh Waktu', 'Paruh Waktu', 'Kontrak'];
    public const STATUS = ['buka' => 'Dibuka', 'tutup' => 'Ditutup'];

    protected $primaryKey = 'uuid';
    protected $table = 'lowongan';
    protected $fillable = [
        'id_sekolah',
        'posisi',
        'jenis',
        'deskripsi',
        'cara_melamar',
        'batas_lamaran',
        'status',
        'author',
    ];

    protected function casts(): array
    {
        return [
            'batas_lamaran' => 'date',
        ];
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah');
    }

    /**
     * Lowongan yang tampil di website: status dibuka dan belum lewat batas lamaran.
     */
    public function scopeTerbuka(Builder $query): Builder
    {
        return $query->where('status', 'buka')
            ->where(function (Builder $q) {
                $q->whereNull('batas_lamaran')
                    ->orWhereDate('batas_lamaran', '>=', now()->toDateString());
            });
    }

    public function sudahLewatBatas(): bool
    {
        return $this->batas_lamaran !== null && $this->batas_lamaran->lt(now()->startOfDay());
    }
}
