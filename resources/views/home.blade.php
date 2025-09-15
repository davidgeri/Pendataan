@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <!-- Total Jemaat -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Jumlah Jemaat</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalJemaat }}</h5>
                </div>
            </div>
        </div>

        <!-- Total Males -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Laki-Laki</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalMale }}</h5>
                </div>
            </div>
        </div>

        <!-- Total Females -->
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">Perempuan</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalFemale }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Young Members (0-18 years) -->
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Jemaat Muda (0-18 Tahun)</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $youngMembers }}</h5>
                </div>
            </div>
        </div>

        <!-- Adult Members (19-59 years) -->
        <div class="col-md-3">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-header">Dewasa (19-59 Tahun)</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $adultMembers }}</h5>
                </div>
            </div>
        </div>

        <!-- Elderly Members (60+ years) -->
        <div class="col-md-3">
            <div class="card text-white bg-dark mb-3">
                <div class="card-header">Lansia (60+ Tahun)</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $elderlyMembers }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Registrations -->
        <div class="col-md-8">
            <div class="card border-primary shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-plus-fill"></i> Pendaftaran Terbaru (2 Hari Terakhir)</h5>
                    <span class="badge bg-light text-dark">{{ $recentRegistrations->count() }} Baru</span>
                </div>
                <div class="card-body">
                    @if($recentRegistrations->isEmpty())
                        <p class="text-muted text-center">Tidak ada pendaftaran baru.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRegistrations as $index => $jemaat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><i class="bi bi-person-circle"></i> {{ $jemaat->nama }}</td>
                                        <td>
                                            @if($jemaat->gender == 'pria')
                                                <span class="badge bg-primary">Laki-Laki</span>
                                            @else
                                                <span class="badge bg-danger">Perempuan</span>
                                            @endif
                                        </td>
                                        <td>{{ $jemaat->created_at->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge bg-success">Baru</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
