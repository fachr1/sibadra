<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RencanaKebutuhan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'rencana_kebutuhans';

    protected $fillable = [
        'nama_blud',
        'nama_unit',
        'tahun_anggaran',
        'program',
        'kegiatan',
        'subkegiatan',
        'jumlah',
        'harga_satuan',
        'jumlah_harga',
        'satuan',
        'ruang',
        'keterangan',
        'spesifikasi',
        'sumber_dana',
        'akun_id',
        'uraian',
    ];

    // relasi ke Akun

    // rencana_kebutuhan -> akun (many to one)
    public function akuns()
    {
        return $this->belongsTo(Akun::class, 'akun_id');
    }
}
