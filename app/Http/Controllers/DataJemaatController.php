<?php

namespace App\Http\Controllers;

use App\Models\DataKeluarga;
use App\Models\DataPekerjaan;
use App\Models\ListJemaat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataJemaatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $areaFilters = $request->input('area_ibadah_raya', []); // gets array or empty array

        $jemaat = ListJemaat::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('no_telepon', 'like', "%{$search}%");
        })->when(!empty($areaFilters), function ($query) use ($areaFilters) {
            return $query->whereIn('area_ibadah_raya', $areaFilters);
        })->paginate(15);

        $jemaat->appends($request->all());

        return view('data-jemaat.index', [
            'jemaat' => $jemaat,
            'search' => $search,
            'areaFilters' => $areaFilters
        ]);
    }


    public function search(Request $request)
    {
        $search = $request->input('search');
        $searchType = $request->input('search_type', 'name');
        $areaFilters = $request->input('area_ibadah_raya', []);
        $month = $request->input('month'); // 👈 grab the month

        $jemaat = ListJemaat::when($search, function ($query) use ($search, $searchType) {
            if ($searchType === 'name') {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_telepon', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'spiritual') {
                $query->where(function ($q) use ($search) {
                    $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(spiritual_journey, '$[*]'))) LIKE ?", ['%' . strtolower($search) . '%']);
                });
            }
        })
            ->when($areaFilters, function ($query) use ($areaFilters) {
                $query->where(function ($q) use ($areaFilters) {
                    foreach ($areaFilters as $area) {
                        $q->orWhereJsonContains('area_ibadah_raya', (string) $area);
                    }
                });
            })
            ->when($month, function ($query) use ($month) {
                $query->whereMonth('tanggal_lahir', $month); // 👈 add this condition
            })
            ->paginate(15)->withQueryString();

        return response()->json([
            'data' => $jemaat->items(),
            'pagination' => (string) $jemaat->links('pagination::bootstrap-4'),
            'total' => $jemaat->total(),
            'count' => $jemaat->count(),
        ]);
    }





    public function filter(Request $request)
    {
        $month = $request->input('month');

        $query = ListJemaat::query();

        if ($month) {
            $query->whereMonth('tanggal_lahir', $month);
        }

        $jemaat = $query->get();

        return response()->json([
            'data' => $jemaat,
            'total' => $jemaat->count(),
        ]);
    }



    public function show($id)
    {
        $jemaat = ListJemaat::with(['keluarga', 'pekerjaan'])->findOrFail($id);

        // dd($jemaat->toArray());


        return view('data-jemaat.show', compact('jemaat'));
    }

    public function destroy($id)
    {
        $jemaat = ListJemaat::findOrFail($id);
        $jemaat->delete();

        return redirect()->route('data-jemaat.index')->with('success', 'Jemaat deleted successfully.');
    }



    public function create()
    {
        return view('data-jemaat.create');
    }

    public function edit($id)
    {
        $jemaat = ListJemaat::with(['pekerjaan', 'keluarga'])->findOrFail($id);

        // Debugging: Check if data is correctly retrieved
        // dd($jemaat->toArray());

        return view('data-jemaat.edit', compact('jemaat'));
    }


    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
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
                'email' => "nullable|email|max:255",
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
            ]);

            if (isset($validatedData['data_anak']) && is_string($validatedData['data_anak'])) {
                $validatedData['data_anak'] = array_map('trim', explode(',', $validatedData['data_anak']));
            }

            // Find the existing jemaat record
            $jemaat = ListJemaat::findOrFail($id);
            $jemaat->update($validatedData);

            // Find and update family data
            $keluarga = DataKeluarga::where('list_jemaat_id', $jemaat->id)->first();
            if ($keluarga) {
                $keluarga->update([
                    'nama_pasangan' => $validatedData['nama_pasangan'] ?? null,
                    'tanggal_pernikahan' => $validatedData['tanggal_pernikahan'] ?? null,
                    'tempat_lahir_pasangan' => $validatedData['tempat_lahir_pasangan'] ?? null,
                    'tanggal_lahir_pasangan' => $validatedData['tanggal_lahir_pasangan'] ?? null,
                    'data_anak' => isset($validatedData['data_anak']) ? json_encode($validatedData['data_anak']) : null,
                    'nama_ayah' => $validatedData['nama_ayah'] ?? null,
                    'nama_ibu' => $validatedData['nama_ibu'] ?? null,
                ]);
            }

            // Find and update employment data
            $pekerjaan = DataPekerjaan::where('list_jemaat_id', $jemaat->id)->first();
            if ($pekerjaan) {
                $pekerjaan->update([
                    'status' => $validatedData['status'],
                    'nama_perusahaan' => $validatedData['nama_perusahaan'] ?? null,
                    'jenis_usaha' => $validatedData['jenis_usaha'] ?? null,
                    'alamat' => $validatedData['alamat'] ?? null,
                    'telepon' => $validatedData['telepon'] ?? null,
                    'fax' => $validatedData['fax'] ?? null,
                    'lama_bekerja' => $validatedData['lama_bekerja'] ?? null,
                    'jabatan' => $validatedData['jabatan'] ?? null,
                ]);
            }

            return redirect()->route('data-jemaat.index')->with('success', 'Data updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error while updating data.');
        }
    }
}
