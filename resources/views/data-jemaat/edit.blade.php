@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('data-jemaat.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h2 class="m-0">Form Jemaat</h2>
    </div>



    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('data-jemaat.update', $jemaat->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ old('nama', $jemaat->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select class="form-control" name="gender" required>
                        <option value="pria" {{ old('gender', $jemaat->gender) == 'pria' ? 'selected' : '' }}>Pria</option>
                        <option value="wanita" {{ old('gender', $jemaat->gender) == 'wanita' ? 'selected' : '' }}>Wanita</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($jemaat->tanggal_lahir)->format('Y-m-d')) }}" required>

                </div>

                <div class="mb-3">
                    <label class="form-label">Golongan Darah</label>
                    <select class="form-control" name="gol_darah" required>
                        <option value="A" {{ old('gol_darah', $jemaat->gol_darah) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('gol_darah', $jemaat->gol_darah) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="O" {{ old('gol_darah', $jemaat->gol_darah) == 'O' ? 'selected' : '' }}>O</option>
                        <option value="AB" {{ old('gol_darah', $jemaat->gol_darah) == 'AB' ? 'selected' : '' }}>AB</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea class="form-control" rows="5" name="address" required>{{ old('address', $jemaat->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="wilayah" class="form-label">Wilayah</label>
                    <select class="form-control" name="wilayah" id="wilayah" required onchange="toggleLainnya()">
                        <option value="Denpasar" {{ old('wilayah', $jemaat->wilayah ?? '') == "Denpasar" ? 'selected' : '' }}>Denpasar</option>
                        <option value="Sanur" {{ old('wilayah', $jemaat->wilayah ?? '') == "Sanur" ? 'selected' : '' }}>Sanur</option>
                        <option value="Kuta" {{ old('wilayah', $jemaat->wilayah ?? '') == "Kuta" ? 'selected' : '' }}>Kuta</option>
                        <option value="Nusa Dua" {{ old('wilayah', $jemaat->wilayah ?? '') == "Nusa Dua" ? 'selected' : '' }}>Nusa Dua</option>
                        <option value="Tabanan" {{ old('wilayah', $jemaat->wilayah ?? '') == "Tabanan" ? 'selected' : '' }}>Tabanan</option>
                        <option value="Gianyar" {{ old('wilayah', $jemaat->wilayah ?? '') == "Gianyar" ? 'selected' : '' }}>Gianyar</option>
                        <option value="Lainnya" {{ old('wilayah', $jemaat->wilayah ?? '') == "Lainnya" ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="wilayah_lainnya" class="form-label">Wilayah Lainnya</label>
                    <input type="text" class="form-control" name="wilayah_lainnya" required
                        value="{{ old('wilayah_lainnya', $jemaat->wilayah_lainnya ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="status_tempat_tinggal" class="form-label">Status Tempat Tinggal</label>
                    <select class="form-control" name="status_tempat_tinggal" id="status_tempat_tinggal" required onchange="toggleLainnya()">
                        <option value="Milik sendiri" {{ old('status_tempat_tinggal', $jemaat->status_tempat_tinggal ?? '') == "Milik sendiri" ? 'selected' : '' }}>Milik sendiri</option>
                        <option value="Milik keluarga" {{ old('status_tempat_tinggal', $jemaat->status_tempat_tinggal ?? '') == "Milik keluarga" ? 'selected' : '' }}>Milik keluarga</option>
                        <option value="Kontrak(Tanah/Rumah)" {{ old('status_tempat_tinggal', $jemaat->status_tempat_tinggal ?? '') == "Kontrak(Tanah/Rumah)" ? 'selected' : '' }}>Kontrak (Tanah/Rumah)</option>
                        <option value="Lainnya" {{ old('status_tempat_tinggal', $jemaat->status_tempat_tinggal ?? '') == "Lainnya" ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status_tempat_tinggal_lainnya" class="form-label">Status Tempat Tinggal Lainnya</label>
                    <input type="text" class="form-control" name="status_tempat_tinggal_lainnya" required
                        value="{{ old('status_tempat_tinggal_lainnya', $jemaat->status_tempat_tinggal_lainnya ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="pemakaman" class="form-label">Pemakaman</label>
                    <select class="form-control" name="pemakaman" id="pemakaman" required onchange="toggleLainnya()">
                        <option value="Belum Terdaftar" {{ old('pemakaman', $jemaat->pemakaman ?? '') == "Belum Terdaftar" ? 'selected' : '' }}>Belum Terdaftar</option>
                        <option value="Terdaftar" {{ old('pemakaman', $jemaat->pemakaman ?? '') == "Terdaftar" ? 'selected' : '' }}>Terdaftar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="no_telepon" class="form-label">No HP / Wa</label>
                    <input type="text" class="form-control" name="no_telepon"
                        value="{{ old('no_telepon', $jemaat->no_telepon ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required
                        value="{{ old('email', $jemaat->email ?? '') }}">
                </div>




            </div>


            <!-- Right Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tanggal_bergabung" class="form-label">Bergabung di Abbalove Bali</label>
                    <input type="date" class="form-control" name="tanggal_bergabung" required
                        value="{{ old('tanggal_bergabung', $jemaat->tanggal_bergabung ? \Carbon\Carbon::parse($jemaat->tanggal_bergabung)->format('Y-m-d') : '') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Area Ibadah Raya</label>
                    <div class="d-flex gap-3 flex-wrap">
                        @php
                        $area_ibadah = old('area_ibadah_raya', is_array($jemaat->area_ibadah_raya) ? $jemaat->area_ibadah_raya : json_decode($jemaat->area_ibadah_raya, true) ?? []);
                        @endphp

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="1" id="umum"
                                {{ in_array("1", $area_ibadah) ? 'checked' : '' }}>
                            <label class="form-check-label" for="umum">Umum</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="2" id="youthpro"
                                {{ in_array("2", $area_ibadah) ? 'checked' : '' }}>
                            <label class="form-check-label" for="youthpro">YouthPro</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="3" id="youthteens"
                                {{ in_array("3", $area_ibadah) ? 'checked' : '' }}>
                            <label class="form-check-label" for="youthteens">YouthTeens</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="4" id="abbakids"
                                {{ in_array("4", $area_ibadah) ? 'checked' : '' }}>
                            <label class="form-check-label" for="abbakids">AbbaKids</label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Fungsi Keterlibatan di dalam jemaat</label>
                    <div class="gap-3 flex-wrap">
                        @php
                        $fungsi = old('fungsi_keterlibatan', is_array($jemaat->fungsi_keterlibatan) ? $jemaat->fungsi_keterlibatan : json_decode($jemaat->fungsi_keterlibatan, true) ?? []);
                        @endphp


                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Anggota Sel" id="anggota_sel"
                                {{ in_array('Anggota Sel', $fungsi) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="anggota_sel">Anggota Sel</label>
                            <input type="text" class="form-control ms-2 mt-2 w-100 {{ in_array('Anggota Sel', $fungsi) ? '' : 'd-none' }}" id="nama_pks" name="nama_pks" placeholder="Nama PKS"
                                value="{{ old('nama_pks', $jemaat->nama_pks ?? '') }}">
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="PKS" id="pks"
                                {{ in_array('PKS', $fungsi) ? 'checked' : '' }}>
                            <label class="form-check-label" for="pks">PKS</label>
                        </div>

                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Pemuridan/Mentoring" id="pemuridan_mentoring"
                                {{ in_array('Pemuridan/Mentoring', $fungsi) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="pemuridan_mentoring">Pemuridan/Mentoring</label>
                            <input type="text" class="form-control ms-2 mt-2 w-100 {{ in_array('Pemuridan/Mentoring', $fungsi) ? '' : 'd-none' }}" id="nama_pemurid" name="nama_pemurid" placeholder="Nama Pemurid/Mentor"
                                value="{{ old('nama_pemurid', $jemaat->nama_pemurid ?? '') }}">
                        </div>

                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Lainnya" id="lainnya"
                                {{ in_array('Lainnya', $fungsi) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="lainnya">Lainnya</label>
                            <input type="text" class="form-control mt-2 w-100 {{ in_array('Lainnya', $fungsi) ? '' : 'd-none' }}" id="fungsi_lainnya" name="fungsi_lainnya" placeholder="Sebutkan fungsi lainnya"
                                value="{{ old('fungsi_lainnya', $jemaat->fungsi_lainnya ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Sudah Mengikuti</label>
                    <div class="gap-3 flex-wrap">
                        @php
                        $spiritual = old('fungsi_keterlibatan', is_array($jemaat->spiritual_journey) ? $jemaat->spiritual_journey : json_decode($jemaat->spiritual_journey, true) ?? []);
                        @endphp

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="SPK Pemenang atau sejenisnya" id="spk"
                                {{ in_array('SPK Pemenang atau sejenisnya', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label" for="spk">SPK Pemenang atau sejenisnya</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="ESC (Excellent Servant Camp)/LBC-A" id="LBCA"
                                {{ in_array('ESC (Excellent Servant Camp)/LBC-A', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label" for="LBCA">ESC (Excellent Servant Camp)/LBC-A</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Leadership Assessment/LBC-B" id="LBCB"
                                {{ in_array('Leadership Assessment/LBC-B', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label" for="LBCB">Leadership Assessment/LBC-B</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Leadership Boot Camp/LBC-C" id="LBCC"
                                {{ in_array('Leadership Boot Camp/LBC-C', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label" for="LBCC">Leadership Boot Camp/LBC-C</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Pria Sejati/Wanita Bijak" id="PSWB"
                                {{ in_array('Pria Sejati/Wanita Bijak', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label" for="PSWB">Pria Sejati/Wanita Bijak</label>
                        </div>

                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Lainnya" id="lainnya_spiritual"
                                {{ in_array('Lainnya', $spiritual) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="lainnya_spiritual">Lainnya</label>
                            <input type="text" class="form-control mt-2 w-100 {{ in_array('Lainnya', $spiritual) ? '' : 'd-none' }}" id="spiritual_lainnya" name="spiritual_lainnya" placeholder="Sebutkan lainnya"
                                value="{{ old('spiritual_lainnya', $jemaat->spiritual_lainnya ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tanggal_baptis_air" class="form-label">Tanggal Baptis Air</label>
                    <input type="date" class="form-control" name="tanggal_baptis_air" required
                        value="{{ old('tanggal_baptis_air', $jemaat->tanggal_baptis_air ? \Carbon\Carbon::parse($jemaat->tanggal_baptis_air)->format('Y-m-d') : '') }}">
                </div>

                <div class="mb-3">
                    <label for="lokasi_baptis_air" class="form-label">Lokasi Baptis Air</label>
                    <input type="text" class="form-control" name="lokasi_baptis_air" required
                        value="{{ old('lokasi_baptis_air', $jemaat->lokasi_baptis_air ?? '') }}">
                </div>

                <!-- New Fields -->

            </div>


        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Keluarga</h5>
        <div class="mb-3">
            <label class="form-label">Status Pernikahan</label>
            <select class="form-control" name="status_pernikahan" required>
                <option value="Menikah" {{ old('status_pernikahan', $jemaat->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                <option value="Belum Menikah" {{ old('status_pernikahan', $jemaat->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                <option value="Janda/Duda" {{ old('status_pernikahan', $jemaat->status_pernikahan) == 'Janda/Duda' ? 'selected' : '' }}>Janda/Duda</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_pernikahan" class="form-label">Tanggal Pernikahan</label>
                <input type="date" class="form-control" id="tanggal_pernikahan" name="tanggal_pernikahan"
                    value="{{ old('tanggal_pernikahan', $jemaat->keluarga->tanggal_pernikahan ? \Carbon\Carbon::parse($jemaat->keluarga->tanggal_pernikahan)->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_pasangan" class="form-label">Nama Pasangan</label>
                <input type="text" class="form-control" id="nama_pasangan" name="nama_pasangan"
                    value="{{ old('nama_pasangan', $jemaat->keluarga->nama_pasangan ?? '') }}">
            </div>
            <div class="col-md-12 mb-3">
                <label for="data_anak" class="form-label">Nama Anak (Jika lebih dari 1, gunakan koma)</label>
                <textarea class="form-control" id="data_anak" name="data_anak" rows="3" placeholder="Pisahkan nama anak dengan koma">{{ trim(old('data_anak', isset($jemaat->keluarga->data_anak) ? implode(', ', json_decode($jemaat->keluarga->data_anak, true)) : '')) }}</textarea>

            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah"
                    value="{{ old('nama_ayah', $jemaat->keluarga->nama_ayah ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_ibu" class="form-label">Nama Ibu</label>
                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu"
                    value="{{ old('nama_ibu', $jemaat->keluarga->nama_ibu ?? '') }}">
            </div>
        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Pendidikan</h5>
        <div class="mb-3">
            <label for="status_pendidikan" class="form-label">Status Pendidikan</label>
            <select class="form-control" name="status_pendidikan" id="status_pendidikan" required>
                <option value="SD" {{ old('status_pendidikan', $jemaat->status_pendidikan ?? '') == "SD" ? 'selected' : '' }}>SD</option>
                <option value="SMP" {{ old('status_pendidikan', $jemaat->status_pendidikan ?? '') == "SMP" ? 'selected' : '' }}>SMP</option>
                <option value="SMA" {{ old('status_pendidikan', $jemaat->status_pendidikan ?? '') == "SMA" ? 'selected' : '' }}>SMA</option>
                <option value="Kuliah" {{ old('status_pendidikan', $jemaat->status_pendidikan ?? '') == "Kuliah" ? 'selected' : '' }}>Kuliah</option>
                <option value="Lainnya" {{ old('status_pendidikan', $jemaat->status_pendidikan ?? '') == "Lainnya" ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="status_pendidikan_lainnya" class="form-label">Status Pendidikan Lainnya</label>
            <input type="text" class="form-control" name="status_pendidikan_lainnya" required
                value="{{ old('status_pendidikan_lainnya', $jemaat->status_pendidikan_lainnya ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="nama_sekolah" class="form-label">Nama Sekolah/Kampus</label>
            <input type="text" class="form-control" name="nama_sekolah" required
                value="{{ old('nama_sekolah', $jemaat->nama_sekolah ?? '') }}">
        </div>


        <div class="mb-3">
            <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
            <select class="form-control" name="pendidikan_terakhir" id="pendidikan_terakhir" required>
                <option value="SD" {{ old('pendidikan_terakhir', $jemaat->pendidikan_terakhir ?? '') == "SD" ? 'selected' : '' }}>SD</option>
                <option value="SMP" {{ old('pendidikan_terakhir', $jemaat->pendidikan_terakhir ?? '') == "SMP" ? 'selected' : '' }}>SMP</option>
                <option value="SMA" {{ old('pendidikan_terakhir', $jemaat->pendidikan_terakhir ?? '') == "SMA" ? 'selected' : '' }}>SMA</option>
                <option value="Kuliah" {{ old('pendidikan_terakhir', $jemaat->pendidikan_terakhir ?? '') == "S1" ? 'selected' : '' }}>S1</option>
                <option value="Lainnya" {{ old('pendidikan_terakhir', $jemaat->pendidikan_terakhir ?? '') == "Lainnya" ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="pendidikan_terakhir_lainnya" class="form-label">Pendidikan Terakhir Lainnya</label>
            <input type="text" class="form-control" name="pendidikan_terakhir_lainnya" required
                value="{{ old('pendidikan_terakhir_lainnya', $jemaat->pendidikan_terakhir_lainnya ?? '') }}">
        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Pekerjaan</h5>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="bekerja" {{ old('status', $jemaat->pekerjaan->status ?? '') == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                    <option value="usaha sendiri" {{ old('status', $jemaat->pekerjaan->status ?? '') == 'usaha sendiri' ? 'selected' : '' }}>Usaha Sendiri</option>
                    <option value="belum bekerja" {{ old('status', $jemaat->pekerjaan->status ?? '') == 'belum bekerja' ? 'selected' : '' }}>Belum Bekerja</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan"
                    value="{{ old('nama_perusahaan', $jemaat->pekerjaan->nama_perusahaan ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="jenis_usaha" class="form-label">Jenis Usaha</label>
                <input type="text" class="form-control" id="jenis_usaha" name="jenis_usaha"
                    value="{{ old('jenis_usaha', $jemaat->pekerjaan->jenis_usaha ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat"
                    value="{{ old('alamat', $jemaat->pekerjaan->alamat ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon"
                    value="{{ old('telepon', $jemaat->pekerjaan->telepon ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="fax" class="form-label">Fax</label>
                <input type="text" class="form-control" id="fax" name="fax"
                    value="{{ old('fax', $jemaat->pekerjaan->fax ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="lama_bekerja" class="form-label">Lama Bekerja</label>
                <input type="text" class="form-control" id="lama_bekerja" name="lama_bekerja"
                    value="{{ old('lama_bekerja', $jemaat->pekerjaan->lama_bekerja ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan"
                    value="{{ old('jabatan', $jemaat->pekerjaan->jabatan ?? '') }}">
            </div>
        </div>




        <div class="mt-3 pb-5">
            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#confirmModal">
                Kirim
            </button>
        </div>

    </form>

    <!-- Bootstrap Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin semua data sudah benar?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="confirmSubmit">Ya, Kirim</button>
                </div>
            </div>
        </div>
    </div>

</div>
<script>
    // Function to toggle input fields based on checkbox state
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("anggota_sel").addEventListener("change", function() {
            document.getElementById("nama_pks").classList.toggle("d-none", !this.checked);
        });

        document.getElementById("pemuridan_mentoring").addEventListener("change", function() {
            document.getElementById("nama_pemurid").classList.toggle("d-none", !this.checked);
        });

        document.getElementById("lainnya").addEventListener("change", function() {
            let inputField = document.getElementById("fungsi_lainnya");
            inputField.classList.toggle("d-none", !this.checked);

            if (!this.checked) {
                inputField.value = ""; // Clear input when hidden
            }
        });


        document.getElementById("lainnya_spiritual").addEventListener("change", function() {
            let inputField = document.getElementById("spiritual_lainnya");
            inputField.classList.toggle("d-none", !this.checked);

            if (!this.checked) {
                inputField.value = ""; // Clear input when hidden
            }
        });


        document.getElementById('confirmSubmit').addEventListener('click', function() {
            document.querySelector('form').submit(); // Submit form when "Yes" is clicked
        });
    });
</script>

<style>
    label {
        font-weight: 500 !important;
    }
</style>
@endsection