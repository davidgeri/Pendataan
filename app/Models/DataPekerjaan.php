<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'data_pekerjaan';

    protected $fillable = [
        'list_jemaat_id',
        'status',
        'nama_perusahaan',
        'jenis_usaha',
        'alamat',
        'telepon',
        'fax',
        'lama_bekerja',
        'jabatan',
    ];

    public function listJemaat()
    {
        return $this->belongsTo(ListJemaat::class);
    }
}
