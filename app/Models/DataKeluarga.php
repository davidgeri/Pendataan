<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKeluarga extends Model
{
    use HasFactory;

    protected $table = 'data_keluarga';

    protected $fillable = [
        'list_jemaat_id',
        'tanggal_pernikahan',
        'nama_pasangan',
        'tempat_lahir_pasangan',
        'tanggal_lahir_pasangan',
        'data_anak',
        'nama_ayah',
        'nama_ibu',
    ];

    protected $casts = [
        'tanggal_pernikahan' => 'date',
        'tanggal_lahir_pasangan' => 'date',
        'data_anak' => 'array',
    ];

    public function listJemaat()
    {
        return $this->belongsTo(ListJemaat::class);
    }
}
