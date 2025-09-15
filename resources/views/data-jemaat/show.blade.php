@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('data-jemaat.index', ['page' => request('page')]) }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <h2 class="mb-4 text-center">Detail Jemaat</h2>

    <div class="row">
        <!-- Left Column: Jemaat Information -->
        <div class="col-md-6">
            <!-- Personal Information -->
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-user"></i> Informasi Jemaat
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>No. Induk Jemaat:</th>
                            <td>{{ $jemaat->no_induk_jemaat }}</td>
                        </tr>
                        <tr>
                            <th>Nama:</th>
                            <td>{{ $jemaat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $jemaat->email }}</td>
                        </tr>
                        <tr>
                            <th>No. Hp / WA:</th>
                            <td>{{ $jemaat->no_telepon }}</td>
                        </tr>
                        <tr>
                            <th>Gender:</th>
                            <td>{{ $jemaat->gender }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir:</th>
                            <td>{{ \Carbon\Carbon::parse($jemaat->tanggal_lahir)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat:</th>
                            <td>{{ $jemaat->address }}</td>
                        </tr>
                        <tr>
                            <th>Golongan Darah:</th>
                            <td>{{ $jemaat->gol_darah }}</td>
                        </tr>
                        <tr>
                            <th>Wilayah:</th>
                            <td>{{ $jemaat->wilayah }}</td>
                        </tr>
                        <tr>
                            <th>Wilayah Lainnya:</th>
                            <td>{{ $jemaat->wilayah_lainnya }}</td>
                        </tr>
                        <tr>
                            <th>Status Tempat Tinggal:</th>
                            <td>{{ $jemaat->status_tempat_tinggal }}</td>
                        </tr>
                        <tr>
                            <th>Status Tempat Tinggal Lainnya:</th>
                            <td>{{ $jemaat->status_tempat_tinggal_lainnya }}</td>
                        </tr>
                        <tr>
                            <th>Pemakaman:</th>
                            <td>{{ $jemaat->pemakaman }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Baptis:</th>
                            <td>{{ $jemaat->tanggal_baptis_air ? \Carbon\Carbon::parse($jemaat->tanggal_baptis_air)->format('d/m/Y') : '-' }}</td>
                        </tr>

                        <tr>
                            <th>Lokasi Baptis:</th>
                            <td>{{ $jemaat->lokasi_baptis_air }}</td>
                        </tr>
                        <tr>
                            <th>Status Pendidikan:</th>
                            <td>{{ $jemaat->status_pendidikan }}</td>
                        </tr>
                        <tr>
                            <th>Status Pendidikan Lainnya:</th>
                            <td>{{ $jemaat->status_pendidikan_lainnya }}</td>
                        </tr>
                        <tr>
                            <th>Pendidikan Terakhir:</th>
                            <td>{{ $jemaat->pendidikan_terakhir }}</td>
                        </tr>
                        <tr>
                            <th>Pendidikan Terakhir Lainnya:</th>
                            <td>{{ $jemaat->pendidikan_terakhir_lainnya }}</td>
                        </tr>
                        <tr>
                            <th>Nama Sekolah/Kampus:</th>
                            <td>{{ $jemaat->nama_sekolah }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Family Data -->
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-users"></i> Data Keluarga
                </div>
                <div class="card-body">
                    @if ($jemaat->keluarga)
                    <table class="table table-borderless">
                        <tr>
                            <th>Status Pernikahan:</th>
                            <td>{{ $jemaat->status_pernikahan }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pasangan:</th>
                            <td>{{ $jemaat->keluarga->nama_pasangan }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pernikahan:</th>
                            <td>{{ optional($jemaat->keluarga)->tanggal_pernikahan ? \Carbon\Carbon::parse($jemaat->keluarga->tanggal_pernikahan)->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ayah:</th>
                            <td>{{ $jemaat->keluarga->nama_ayah }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ibu:</th>
                            <td>{{ $jemaat->keluarga->nama_ibu }}</td>
                        </tr>
                        <tr>
                            <th>Data Anak:</th>
                            <td>
                                <ul class="list-unstyled">
                                    @foreach (json_decode($jemaat->keluarga->data_anak ?? '[]', true) as $index => $anak)
                                    <li>{{ $index + 1 }}. {{ ucfirst($anak) }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>

                    </table>
                    @else
                    <p class="text-muted">Tidak ada data keluarga.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Religious & Work Information -->
        <div class="col-md-6">
            <!-- Kejemaatan Data -->
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-church"></i> Data Kejemaatan
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>Tanggal Bergabung:</th>
                            <td>{{ $jemaat->tanggal_bergabung ? \Carbon\Carbon::parse($jemaat->tanggal_bergabung)->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Area Ibadah Raya:</th>
                            <td>
                                @if(!empty($jemaat->area_ibadah_raya))
                                <ul class="list-unstyled">
                                    @foreach($jemaat->area_ibadah_raya as $area)
                                    <li>{{ ['1' => 'Umum', '2' => 'Youth Pro', '3' => 'Youth Teens', '4' => 'Abba Kids'][$area] ?? $area }}</li>
                                    @endforeach
                                </ul>
                                @else
                                <span class="text-muted">Tidak ada data</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Fungsi Keterlibatan:</th>
                            <td>
                                @if(!empty($jemaat->fungsi_keterlibatan))
                                <ul class="list-unstyled">
                                    @foreach($jemaat->fungsi_keterlibatan as $fungsi)
                                    @if($fungsi === "Lainnya")
                                    @continue
                                    @endif
                                    <li>-{{ $fungsi }}</li>
                                    @endforeach
                                </ul>
                                @else
                                <span class="text-muted">Tidak ada data</span>
                                @endif
                            </td>

                        </tr>
                        <tr>
                            <th>Nama Pemurid:</th>
                            <td>{{ $jemaat->nama_pemurid }}</td>
                        </tr>
                        <tr>
                            <th>Nama PKS:</th>
                            <td>{{ $jemaat->nama_pks }}</td>
                        </tr>
                        <tr>
                            <th>Fungsi Lainnya:</th>
                            <td>{{ $jemaat->fungsi_lainnya }}</td>
                        </tr>
                        <tr>
                            <th>Spiritual Journey:</th>
                            <td>
                                @if(!empty($jemaat->spiritual_journey))
                                <ul class="list-unstyled">
                                    @foreach($jemaat->spiritual_journey as $journey)
                                    @if($journey === "Lainnya")
                                    @continue
                                    @endif
                                    <li>-{{ $journey }}</li>
                                    @endforeach
                                </ul>
                                @else
                                <span class="text-muted">Tidak ada data</span>
                                @endif
                            </td>

                        </tr>
                        <tr>
                            <th>Spiritual Journey Lainnya:</th>
                            <td>{{ $jemaat->spiritual_lainnya }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Work Data -->
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-briefcase"></i> Data Pekerjaan
                </div>
                <div class="card-body">
                    @if ($jemaat->pekerjaan)
                    <table class="table table-borderless">
                        <tr>
                            <th>Status:</th>
                            <td>{{ $jemaat->pekerjaan->status }}</td>
                        </tr>
                        <tr>
                            <th>Nama Perusahaan:</th>
                            <td>{{ $jemaat->pekerjaan->nama_perusahaan }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Usaha:</th>
                            <td>{{ $jemaat->pekerjaan->jenis_usaha }}</td>
                        </tr>
                        <tr>
                            <th>Alamat:</th>
                            <td>{{ $jemaat->pekerjaan->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Telepon:</th>
                            <td>{{ $jemaat->pekerjaan->telepon }}</td>
                        </tr>
                        <tr>
                            <th>Fax:</th>
                            <td>{{ $jemaat->pekerjaan->fax }}</td>
                        </tr>
                        <tr>
                            <th>Jabatan:</th>
                            <td>{{ $jemaat->pekerjaan->jabatan }}</td>
                        </tr>
                        <tr>
                            <th>Lama Bekerja:</th>
                            <td>{{ $jemaat->pekerjaan->lama_bekerja }}</td>
                        </tr>
                    </table>
                    @else
                    <p class="text-muted">Tidak ada data pekerjaan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection