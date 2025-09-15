<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListJemaat; // Assuming your model is named Jemaat
use App\Models\DataKeluarga; // Assuming your model is named Jemaat
use App\Models\DataPekerjaan; // Assuming your model is named Jemaat
use Illuminate\Validation\Rule;

class JemaatPublicController extends Controller
{
    public function create()
    {
        return view('public.form-jemaat'); // Create this Blade file
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate(
                [
                    'nama' => 'required|string|max:255',
                    'gender' => ['required', Rule::in(['pria', 'wanita'])],
                    'tanggal_lahir' => 'nullable|date',
                    'gol_darah' => 'nullable|string|max:3',
                    'status_pernikahan' => 'nullable|string|max:255',
                    'address' => 'nullable|string',
                    'wilayah' => 'nullable|string|max:255',
                    'wilayah_lainnya' => 'nullable|string|max:255',
                    'status_tempat_tinggal' => 'nullable|string|max:255',
                    'status_tempat_tinggal_lainnya' => 'nullable|string|max:255',
                    'pemakaman' => 'nullable|string|max:255',
                    'no_telepon' => 'nullable|string|max:20',
                    'no_telepon_rumah' => 'nullable|string|max:20',
                    'no_telepon_wa' => 'nullable|string|max:20',
                    'email' => 'nullable|email|max:255',
                    'area_ibadah_raya' => 'nullable|array',
                    'tanggal_baptis_air' => 'nullable|date',
                    'tanggal_bergabung' => 'nullable|date',
                    'status_pendidikan' => 'nullable|string|max:255',
                    'status_pendidikan_lainnya' => 'nullable|string|max:255',
                    'pendidikan_terakhir' => 'nullable|string|max:255',
                    'pendidikan_terakhir_lainnya' => 'nullable|string|max:255',
                    'nama_sekolah' => 'nullable|string|max:255',
                    'lokasi_baptis_air' => 'nullable|string|max:255',
                    'degree' => 'nullable|array',
                    'fungsi_keterlibatan' => 'nullable|array',
                    'spiritual_journey' => 'nullable|array',
                    'nama_pks' => 'nullable|string|max:255',
                    'nama_pemurid' => 'nullable|string|max:255',
                    'fungsi_lainnya' => 'nullable|string|max:255',
                    'spiritual_lainnya' => 'nullable|string|max:255',

                    // Family Data
                    'tanggal_pernikahan' => 'nullable|date',
                    'nama_pasangan' => 'nullable|string|max:255',
                    'tempat_lahir_pasangan' => 'nullable|string|max:255',
                    'tanggal_lahir_pasangan' => 'nullable|date',
                    'data_anak' => 'nullable|string|max:1000', // Accept string first
                    'nama_ayah' => 'nullable|string|max:255',
                    'nama_ibu' => 'nullable|string|max:255',

                    // Employment Data
                    'status' => 'nullable|in:bekerja,usaha sendiri,belum bekerja',
                    'nama_perusahaan' => 'nullable|string|max:255',
                    'jenis_usaha' => 'nullable|string|max:255',
                    'alamat' => 'nullable|string|max:255',
                    'telepon' => 'nullable|string|max:20',
                    'fax' => 'nullable|string|max:20',
                    'lama_bekerja' => 'nullable|string|max:255',
                    'jabatan' => 'nullable|string|max:255',
                ],
            );

            // Generate `no_induk_jemaat`
            $lastJemaat = ListJemaat::latest('id')->first();
            if ($lastJemaat && preg_match('/AMB-(\d{4})/', $lastJemaat->no_induk_jemaat, $matches)) {
                $newNumber = (int) $matches[1] + 1;
            } else {
                $newNumber = 1;
            }

            if (isset($validatedData['data_anak']) && is_string($validatedData['data_anak'])) {
                $validatedData['data_anak'] = array_map('trim', explode(',', $validatedData['data_anak']));
            }

            $validatedData['no_induk_jemaat'] = 'AMB-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            // Create the jemaat record
            $jemaat = ListJemaat::create($validatedData);

            // Store family data in DataKeluarga
            DataKeluarga::create([
                'list_jemaat_id' => $jemaat->id,
                'nama_pasangan' => $validatedData['nama_pasangan'] ?? null,
                'tanggal_pernikahan' => $validatedData['tanggal_pernikahan'] ?? null,
                'tempat_lahir_pasangan' => $validatedData['tempat_lahir_pasangan'] ?? null,
                'tanggal_lahir_pasangan' => $validatedData['tanggal_lahir_pasangan'] ?? null,
                'data_anak' => isset($validatedData['data_anak']) ? json_encode($validatedData['data_anak']) : null,
                'nama_ayah' => $validatedData['nama_ayah'] ?? null,
                'nama_ibu' => $validatedData['nama_ibu'] ?? null,
            ]);

            // Store employment data in DataPekerjaan
            DataPekerjaan::create([
                'list_jemaat_id' => $jemaat->id,
                'status' => $validatedData['status'], // Stored as a single string
                'nama_perusahaan' => $validatedData['nama_perusahaan'] ?? null,
                'jenis_usaha' => $validatedData['jenis_usaha'] ?? null,
                'alamat' => $validatedData['alamat'] ?? null,
                'telepon' => $validatedData['telepon'] ?? null,
                'fax' => $validatedData['fax'] ?? null,
                'lama_bekerja' => $validatedData['lama_bekerja'] ?? null,
                'jabatan' => $validatedData['jabatan'] ?? null,
            ]);

            return redirect()->route('finish-input')->with('success', 'Data Anda Berhasil Disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error Saat Menyimpan Data.');
        }
    }
}
