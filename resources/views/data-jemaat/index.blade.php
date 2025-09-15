@extends('layouts.app')

@section('content')

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif


<div class="container">
    <!-- Header with Insert Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Jemaat</h2>
        <div>
            <a href="{{ route('export.jemaat') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <a href="{{ route('data-jemaat.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
        </div>
    </div>


    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah yakin mau menghapus data ini?
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <div class="row align-items-end mb-3 g-3">
        <!-- Search type selector -->
        <div class="col-md-3 col-lg-2">
            <label for="searchType" class="form-label">Search By</label>
            <select id="searchType" class="form-select">
                <option value="name">Name</option>
                <option value="spiritual">Spiritual Journey</option>
            </select>
        </div>

        <!-- Search input -->
        <div class="col-md-9 col-lg-6">
            <label for="search" class="form-label">Search</label>
            <input type="text" id="search" class="form-control" placeholder="Enter keyword...">
        </div>

        <!-- Month filter -->
        <div class="col-md-6 col-lg-4">
            <label for="monthFilter" class="form-label">Filter Bulan Lahir</label>
            <select id="monthFilter" class="form-select">
                <option value="">All Months</option>
                <option value="01">January</option>
                <option value="02">February</option>
                <option value="03">March</option>
                <option value="04">April</option>
                <option value="05">May</option>
                <option value="06">June</option>
                <option value="07">July</option>
                <option value="08">August</option>
                <option value="09">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
    </div>


    <div class="mb-2">
        <p>Filter Area Ibadah:</p>
        <label><input type="checkbox" name="area_ibadah_raya[]" value="1"> Umum</label>
        <label><input type="checkbox" name="area_ibadah_raya[]" value="2"> Youth Pro</label>
        <label><input type="checkbox" name="area_ibadah_raya[]" value="3"> Youth Teens</label>
        <label><input type="checkbox" name="area_ibadah_raya[]" value="4"> Abba Kids</label>
    </div>


    <!-- Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>No Telepon</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="jemaat-table">
            @foreach ($jemaat as $item)
            <tr>
                <td>{{ $item->no_induk_jemaat }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : "-" }}</td>
                <td>{{ $item->no_telepon ? $item->no_telepon : "-" }}</td>
                <td>
                    <a href="{{ route('data-jemaat.show', $item->id) }}?page={{ request('page') }}&search={{ request('search') }}&month={{ request('month') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('data-jemaat.edit', $item->id) }}?page={{ request('page') }}&search={{ request('search') }}&month={{ request('month') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i>
                        </button>

                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
    <!-- Total Data Count & Pagination in One Row -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <strong class="data-count">Showing {{ $jemaat->count() }} of {{ $jemaat->total() }} data</strong>

        <div class="pagination-wrapper">
            {{ $jemaat->links('pagination::bootstrap-4') }}
        </div>

    </div>


    <!-- jQuery for AJAX Live Search -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function () {
        // --- Helpers ---
        function formatDate(dateStr) {
            let date = new Date(dateStr);
            let day = date.getDate().toString().padStart(2, '0');
            let month = (date.getMonth() + 1).toString().padStart(2, '0');
            let year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        function fetchData(page = 1) {
            const search = $('#search').val();
            const searchType = $('#searchType').val();
            const month = $('#monthFilter').val();
            const areaFilters = $('input[name="area_ibadah_raya[]"]:checked').map(function () {
                return this.value;
            }).get();

            $.ajax({
                url: "{{ route('data-jemaat.search') }}?page=" + page,
                type: "GET",
                data: {
                    search: search,
                    search_type: searchType,
                    month: month,
                    area_ibadah_raya: areaFilters
                },
                success: function (data) {
                    // Update URL with current filters
                    let urlParams = new URLSearchParams();
                    urlParams.set('page', page);
                    urlParams.set('search', search);
                    urlParams.set('search_type', searchType);
                    urlParams.set('month', month);
                    areaFilters.forEach(val => urlParams.append('area_ibadah_raya[]', val));
                    history.pushState(null, '', '?' + urlParams.toString());

                    // Table rendering
                    let rows = "";
                    if (data.data.length > 0) {
                        data.data.forEach(function (item) {
                            rows += `
                                <tr>
                                    <td>${item.no_induk_jemaat}</td>
                                    <td>${item.nama}</td>
                                    <td>${item.tanggal_lahir ? formatDate(item.tanggal_lahir) : "-"}</td>
                                    <td>${item.no_telepon || "-"}</td>
                                    <td>
                                        <a href="/data-jemaat/${item.id}?${urlParams.toString()}" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i></a>
                                        <a href="/data-jemaat/${item.id}/edit?${urlParams.toString()}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="${item.id}" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>`;
                        });
                    } else {
                        rows = `<tr><td colspan="5" class="text-center">No results found</td></tr>`;
                    }

                    $('#jemaat-table').html(rows);
                    $('.data-count').text(`Showing ${data.count} of ${data.total} data`);
                    $('.pagination-wrapper').html(data.pagination).show();

                    // Hook up delete buttons
                    $('.delete-btn').on('click', function () {
                        const jemaatId = $(this).data('id');
                        $('#deleteForm').attr('action', `/data-jemaat/${jemaatId}`);
                    });
                }
            });
        }

        // --- Init from URL on first load ---
        const urlParams = new URLSearchParams(window.location.search);
        $('#search').val(urlParams.get('search') || '');
        $('#searchType').val(urlParams.get('search_type') || 'name');
        $('#monthFilter').val(urlParams.get('month') || '');
        urlParams.getAll('area_ibadah_raya[]').forEach(value => {
            $(`input[name="area_ibadah_raya[]"][value="${value}"]`).prop('checked', true);
        });

        fetchData(urlParams.get('page') || 1);

        // --- Unified Event Handlers ---
        $('#search, #searchType, #monthFilter').on('change keyup', function () {
            fetchData(1);
        });

        $('input[name="area_ibadah_raya[]"]').on('change', function () {
            fetchData(1);
        });

        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            const page = $(this).attr('href').split('page=')[1];
            fetchData(page);
        });
    });
</script>








</div>
@endsection