<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListJemaat extends Model
{
    use HasFactory;

    protected $table = 'list_jemaats';

    protected $fillable = [
        'nama',
        'gender',
        'no_induk_jemaat',
        'tanggal_lahir',
        'gol_darah',
        'status_pernikahan',
        'address',
        'wilayah',
        'wilayah_lainnya',
        'status_tempat_tinggal',
        'status_tempat_tinggal_lainnya',
        'pemakaman',
        'no_telepon',
        'no_telepon_rumah',
        'no_telepon_wa',
        'email',
        'area_ibadah_raya',
        'tanggal_baptis_air',
        'tanggal_bergabung',
        'status_pendidikan',
        'status_pendidikan_lainnya',
        'pendidikan_terakhir',
        'pendidikan_terakhir_lainnya',
        'nama_sekolah',
        'degree',
        'lokasi_baptis_air',
        'fungsi_keterlibatan',
        'spiritual_journey',
        'nama_pks',
        'nama_pemurid',
        'fungsi_lainnya',
        'spiritual_lainnya',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_baptis_air' => 'date',
        'tanggal_bergabung' => 'date',
        'fungsi_keterlibatan' => 'array',
        'spiritual_journey' => 'array',
        'degree' => 'array',
        'area_ibadah_raya' => 'array',
    ];

    public function keluarga()
    {
        return $this->hasOne(DataKeluarga::class);
    }

    public function pekerjaan()
    {
        return $this->hasOne(DataPekerjaan::class);
    }

    protected static function boot()
    {
        parent::boot();

        // Ensure related data is deleted before deleting the parent record
        static::deleting(function ($jemaat) {
            $jemaat->keluarga()->delete();
            $jemaat->pekerjaan()->delete();
        });
    }
}
