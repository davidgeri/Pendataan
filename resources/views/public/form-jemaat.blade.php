@extends('layouts.public')

@section('content')
<div class="container">
    <div class="d-flex">
        <h2 class="mb-4 mt-3">Form Jemaat Abbalove Bali</h2>
    </div>
    <hr>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form id="myForm" action="{{ route('form-jemaat.store') }}" method="POST">
        @csrf
        <div class="mb-4 d-flex">
            <input class="form-check-input" type="checkbox" name="bersedia" value="bersedia" id="bersedia">
            <label class="form-check-label ms-2" for="bersedia">
                Dengan ini Saya bersedia menjadi jemaat Abbalove Bali
            </label>
        </div>
        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender" required>
                        <option value="pria">Pria</option>
                        <option value="wanita">Wanita</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Golongan Darah</label>
                    <select class="form-select" name="gol_darah" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="O">O</option>
                        <option value="AB">AB</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea class="form-control" rows="5" name="address" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Wilayah</label>
                    <select class="form-select" name="wilayah" required>
                        <option value="Denpasar">Denpasar</option>
                        <option value="Sanur">Sanur</option>
                        <option value="Kuta">Kuta</option>
                        <option value="Nusa Dua">Nusa Dua</option>
                        <option value="Tabanan">Tabanan</option>
                        <option value="Gianyar">Gianyar</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3 d-none" id="wilayahLainnyaContainer">
                    <input type="text" class="form-control" name="wilayah_lainnya" placeholder="Sebutkan Wilayah Lainnya">
                </div>


                <div class="mb-3">
                    <label for="status_tempat_tinggal" class="form-label">Status Tempat Tinggal</label>
                    <select class="form-select" name="status_tempat_tinggal" id="status_tempat_tinggal" required>
                        <option value="Milik sendiri">Milik sendiri</option>
                        <option value="Milik keluarga">Milik keluarga</option>
                        <option value="Kontrak(Tanah/Rumah)">Kontrak (Tanah/Rumah)</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3 d-none" id="statusTempatTinggalContainer">
                    <input type="text" class="form-control" name="status_tempat_tinggal_lainnya" placeholder="Sebutkan Status Tempat Tinggal Lainnya">
                </div>


                <div class="mb-3">
                    <label for="no_telepon" class="form-label">No. HP / WA</label>
                    <input type="text" class="form-control" name="no_telepon">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tanggal_bergabung" class="form-label">Bergabung di Abbalove Bali</label>
                    <input type="date" class="form-control" name="tanggal_bergabung" required value="">
                </div>

                <div class="mb-4">
                    <label class="form-label">Area Ibadah Raya</label>
                    <div class="d-flex gap-3 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="1" id="umum">
                            <label class="form-check-label" for="umum">Umum</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="2" id="youthpro">
                            <label class="form-check-label" for="youthpro">YouthPro</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="3" id="youthteens">
                            <label class="form-check-label" for="youthteens">YouthTeens</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="area_ibadah_raya[]" value="4" id="abbakids">
                            <label class="form-check-label" for="abbakids">AbbaKids</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tanggal_baptis_air" class="form-label">Tanggal Baptis Air</label>
                    <input type="date" class="form-control" name="tanggal_baptis_air" required value="">
                </div>

                <div class="mb-3">
                    <label for="lokasi_baptis_air" class="form-label">Lokasi Baptis Air</label>
                    <input type="text" class="form-control" name="lokasi_baptis_air" required>
                </div>

                <div class="mb-3">
                    <label for="pemakaman" class="form-label">Pemakaman</label>
                    <select class="form-select" name="pemakaman" id="pemakaman" required>
                        <option value="Belum Terdaftar">Belum Terdaftar</option>
                        <option value="Terdaftar">Terdaftar</option>
                    </select>
                </div>



                <div class="mb-4">
                    <label class="form-label">Fungsi Keterlibatan di dalam jemaat</label>
                    <div class="gap-3 flex-wrap">
                        <!-- Anggota Sel Checkbox -->
                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Anggota Sel" id="anggota_sel">
                            <label class="form-check-label ms-2" for="anggota_sel">Anggota Sel</label>
                            <input type="text" class="form-control ms-2 d-none mt-2 w-100" id="nama_pks" name="nama_pks" placeholder="Nama PKS">
                        </div>


                        <!-- PKS Checkbox -->
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="PKS" id="pks">
                            <label class="form-check-label" for="pks">PKS</label>
                        </div>

                        <!-- Pemuridan Checkbox -->
                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Pemuridan/Mentoring" id="pemuridan_mentoring">
                            <label class="form-check-label ms-2" for="pemuridan_mentoring">Pemuridan/Mentoring</label>
                            <input type="text" class="form-control ms-2 d-none mt-2 w-100" id="nama_pemurid" name="nama_pemurid" placeholder="Nama Pemurid/Mentor">
                        </div>


                        <!-- Lainnya Checkbox -->
                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="fungsi_keterlibatan[]" value="Lainnya" id="lainnya">
                            <label class="form-check-label ms-2" for="lainnya">Lainnya</label>
                            <input type="text" class="form-control d-none mt-2 w-100" id="fungsi_lainnya" name="fungsi_lainnya" placeholder="Sebutkan fungsi lainnya">
                        </div>

                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Sudah Mengikuti</label>
                    <div class="gap-3 flex-wrap">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="SPK Pemenang atau sejenisnya" id="spk">
                            <label class="form-check-label" for="spk">SPK Pemenang atau sejenisnya</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="ESC (Excellent Servant Camp)/LBC-A" id="esc">
                            <label class="form-check-label" for="esc">ESC (Excellent Servant Camp)/LBC-A</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Leadership Assessment/LBC-B" id="lbc-b">
                            <label class="form-check-label" for="lbc-b">Leadership Assessment/LBC-B</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Leadership Boot Camp/LBC-C" id="lbc-c">
                            <label class="form-check-label" for="lbc-c">Leadership Boot Camp/LBC-C</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Pria Sejati/Wanita Bijak" id="wb/ps">
                            <label class="form-check-label" for="wb/ps">Pria Sejati/Wanita Bijak</label>
                        </div>
                        <div class="form-check d-flex flex-wrap align-items-center mb-2">
                            <input class="form-check-input" type="checkbox" name="spiritual_journey[]" value="Lainnya" id="lainnya_spiritual">
                            <label class="form-check-label ms-2" for="lainnya_spiritual">Lainnya</label>
                            <input type="text" class="form-control d-none mt-2 w-100" id="spiritual_lainnya" name="spiritual_lainnya" placeholder="Sebutkan lainnya">
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Keluarga</h5>
        <div class="mb-3">
            <label class="form-label">Status Pernikahan</label>
            <select class="form-select" name="status_pernikahan" required>
                <option value="Belum Menikah">Belum Menikah</option>
                <option value="Menikah">Menikah</option>
                <option value="Janda/Duda">Janda/Duda</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_pernikahan" class="form-label">Tanggal Pernikahan</label>
                <input type="date" class="form-control" id="tanggal_pernikahan" name="tanggal_pernikahan" value="">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_pasangan" class="form-label">Nama Pasangan</label>
                <input type="text" class="form-control" id="nama_pasangan" name="nama_pasangan">
            </div>
            <div class="col-md-12 mb-3">
                <label for="data_anak" class="form-label">Nama Anak (Jika lebih dari 1, gunakan koma)</label>
                <textarea class="form-control" id="data_anak" name="data_anak" rows="3" placeholder="Pisahkan nama anak dengan koma">{{ trim(old('data_anak', isset($jemaat->data_anak) ? implode(', ', $jemaat->data_anak) : '')) }}</textarea>

            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_ibu" class="form-label">Nama Ibu</label>
                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu">
            </div>

        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Pendidikan</h5>
        <div class="row">
            <div class="mb-3">
                <label for="status_pendidikan" class="form-label">Status Pendidikan</label>
                <select class="form-select" name="status_pendidikan" id="status_pendidikan" required>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="Kuliah">Kuliah</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3 d-none" id="statusPendidikanContainer">
                <input type="text" class="form-control" name="status_pendidikan_lainnya" placeholder="Sebutkan Status Pendidikan Lainnya">
            </div>
            <!-- Input Field (7 Columns) -->
            <div>
                <label for="nama_sekolah" class="form-label">Nama Sekolah/Kampus</label>
                <input type="text" class="form-control" name="nama_sekolah" required>
            </div>

            <!-- Checkboxes (5 Columns) -->
            <div class="mb-3">
                <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                <select class="form-select" name="pendidikan_terakhir" id="pendidikan_terakhir" required>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="S1">S1</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3 d-none" id="pendidikanTerakhirContainer">
                <input type="text" class="form-control" name="pendidikan_terakhir_lainnya" placeholder="Sebutkan Pendidikan Terakhir Lainnya">
            </div>
        </div>

        <h5 class="bg-dark text-white p-2 rounded">Data Pekerjaan</h5>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="bekerja">Bekerja</option>
                    <option value="usaha sendiri">Usaha Sendiri</option>
                    <option value="belum bekerja">Belum Bekerja</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan">
            </div>
            <div class="col-md-6 mb-3">
                <label for="jenis_usaha" class="form-label">Jenis Usaha</label>
                <input type="text" class="form-control" id="jenis_usaha" name="jenis_usaha">
            </div>
            <div class="col-md-6 mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat">
            </div>
            <div class="col-md-6 mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon">
            </div>
            <div class="col-md-6 mb-3">
                <label for="fax" class="form-label">Fax</label>
                <input type="text" class="form-control" id="fax" name="fax">
            </div>
            <div class="col-md-6 mb-3">
                <label for="lama_bekerja" class="form-label">Lama Bekerja</label>
                <input type="text" class="form-control" id="lama_bekerja" name="lama_bekerja">
            </div>
            <div class="col-md-6 mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan">
            </div>
        </div>



        <button type="button" class="btn btn-primary w-100" id="openModalButton">
            Kirim
        </button>

        <p id="error-message" style="color: red; display: none;">Anda Harus bersedia menjadi jemaat terlebih dahulu sebelum mengirim data.</p>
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
    document.addEventListener("DOMContentLoaded", function() {
        const wilayahSelect = document.querySelector("select[name='wilayah']");
        const wilayahLainnyaContainer = document.getElementById("wilayahLainnyaContainer");
        const wilayahLainnyaInput = document.querySelector("input[name='wilayah_lainnya']");

        const statusSelect = document.getElementById("status_tempat_tinggal");
        const statusContainer = document.getElementById("statusTempatTinggalContainer");
        const statusInput = document.querySelector("input[name='status_tempat_tinggal_lainnya']");

        const statusPendidikanSelect = document.getElementById("status_pendidikan");
        const statusPendidikanContainer = document.getElementById("statusPendidikanContainer");
        const statusPendidikanInput = document.querySelector("input[name='status_pendidikan_lainnya']");

        const pTerakhirSelect = document.getElementById("pendidikan_terakhir");
        const pTerakhirContainer = document.getElementById("pendidikanTerakhirContainer");
        const pTerakhirInput = document.querySelector("input[name='pendidikan_terakhir_lainnya']");

        function toggleWilayahLainnya() {
            if (wilayahSelect.value === "Lainnya") {
                wilayahLainnyaContainer.classList.remove("d-none");
                wilayahLainnyaInput.required = true;
            } else {
                wilayahLainnyaContainer.classList.add("d-none");
                wilayahLainnyaInput.required = false;
                wilayahLainnyaInput.value = ""; // Clear input when hidden
            }
        }

        function toggleStatusLainnya() {
            if (statusSelect.value === "Lainnya") {
                statusContainer.classList.remove("d-none");
                statusInput.required = true;
            } else {
                statusContainer.classList.add("d-none");
                statusInput.required = false;
                statusInput.value = ""; // Clear input when hidden
            }
        }

        function toggleStatusPendidikanLainnya() {
            if (statusPendidikanSelect.value === "Lainnya") {
                statusPendidikanContainer.classList.remove("d-none");
                statusPendidikanInput.required = true;
            } else {
                statusPendidikanContainer.classList.add("d-none");
                statusPendidikanInput.required = false;
                statusPendidikanInput.value = ""; // Clear input when hidden
            }
        }

        function togglepTerakhirLainnya() {
            if (pTerakhirSelect.value === "Lainnya") {
                pTerakhirContainer.classList.remove("d-none");
                pTerakhirInput.required = true;
            } else {
                pTerakhirContainer.classList.add("d-none");
                pTerakhirInput.required = false;
                pTerakhirInput.value = ""; // Clear input when hidden
            }
        }

        const statusPernikahanSelect = document.querySelector("select[name='status_pernikahan']");
        const tanggalPernikahanContainer = document.getElementById("tanggal_pernikahan").closest(".col-md-6");
        const namaPasanganContainer = document.getElementById("nama_pasangan").closest(".col-md-6");
        const dataAnakContainer = document.getElementById("data_anak").closest(".col-md-12");

        function togglePernikahanFields() {
            const selectedStatus = statusPernikahanSelect.value;

            if (selectedStatus === "Menikah" || selectedStatus === "Janda/Duda") {
                tanggalPernikahanContainer.classList.remove("d-none");
                namaPasanganContainer.classList.remove("d-none");
                dataAnakContainer.classList.remove("d-none");

                document.getElementById("tanggal_pernikahan").required = true;
                document.getElementById("nama_pasangan").required = true;
                document.getElementById("data_anak").required = false; // Anak mungkin opsional
            } else {
                tanggalPernikahanContainer.classList.add("d-none");
                namaPasanganContainer.classList.add("d-none");
                dataAnakContainer.classList.add("d-none");

                document.getElementById("tanggal_pernikahan").required = false;
                document.getElementById("nama_pasangan").required = false;
                document.getElementById("data_anak").required = false;

                document.getElementById("tanggal_pernikahan").value = "";
                document.getElementById("nama_pasangan").value = "";
                document.getElementById("data_anak").value = "";
            }
        }

        // Run the function on page load in case there's a preselected value
        togglePernikahanFields();
        toggleStatusPendidikanLainnya();
        togglepTerakhirLainnya();

        toggleWilayahLainnya(); // Run on page load in case "Lainnya" is pre-selected
        toggleStatusLainnya(); // Run on page load in case "Lainnya" is pre-selected

        statusPendidikanSelect.addEventListener("change", toggleStatusPendidikanLainnya);
        pTerakhirSelect.addEventListener("change", togglepTerakhirLainnya);
        statusPernikahanSelect.addEventListener("change", togglePernikahanFields);
        wilayahSelect.addEventListener("change", toggleWilayahLainnya);
        statusSelect.addEventListener("change", toggleStatusLainnya);
        // Listen for changes
        wilayahSelect.addEventListener("change", toggleWilayahLainnya);
        document.getElementById("anggota_sel").addEventListener("change", function() {
            document.getElementById("nama_pks").classList.toggle("d-none", !this.checked);
        });

        document.getElementById("pemuridan_mentoring").addEventListener("change", function() {
            document.getElementById("nama_pemurid").classList.toggle("d-none", !this.checked);
        });

        document.getElementById("lainnya").addEventListener("change", function() {
            document.getElementById("fungsi_lainnya").classList.toggle("d-none", !this.checked);
        });

        document.getElementById("lainnya_spiritual").addEventListener("change", function() {
            document.getElementById("spiritual_lainnya").classList.toggle("d-none", !this.checked);
        });

        // Manually open the modal only when the checkbox is checked
        document.getElementById("openModalButton").addEventListener("click", function() {
            let checkbox = document.getElementById("bersedia");

            if (!checkbox.checked) {
                alert("Anda harus mencentang checkbox kesediaan berjemaat sebelum mengirim formulir.");
            } else {
                let modal = new bootstrap.Modal(document.getElementById("confirmModal"));
                modal.show();
            }
        });

        // Submit form when "Yes" is clicked in the modal
        document.getElementById('confirmSubmit').addEventListener('click', function() {
            document.querySelector('form').submit();
        });
    });
</script>





<style>
    label {
        font-weight: 500 !important;
    }
</style>

@endsection