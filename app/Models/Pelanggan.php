<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'jenis_kelamin',
        'alamat',
        'nomor_telepon',
        'email',
        'status_pelanggan',
        'created_by',
    ];

    public static function generateKode(): string
    {
        $year = date('Y');
        $last = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
        return 'PLG-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function rekapitulasi()
    {
        return $this->hasMany(Rekapitulasi::class, 'id_pelanggan');
    }
}
