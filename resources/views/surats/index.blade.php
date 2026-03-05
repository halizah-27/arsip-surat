@extends('layouts.app')

@section('title', 'Arsip Surat')
@section('page-title', 'Manajemen Arsip Surat')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center" 
         style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
        <h5 class="mb-0">
            <i class="bi bi-folder2-open me-2"></i>Daftar Arsip Surat
        </h5>
        <a href="{{ route('surats.create') }}" class="btn btn-light">
            <i class="bi bi-plus-circle me-2"></i>Tambah Surat Baru
        </a>
    </div>

    <div class="card-body">

        <!-- Search -->
        <div class="mb-4">
            <form action="{{ route('surats.index') }}" method="GET" id="searchForm">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-search me-1"></i>Cari Surat
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text" 
                                   class="form-control" 
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari berdasarkan No Agenda, Nomor Surat, Hal, atau Isi Disposisi...">

                            @if(request('search') || request('tanggal'))
                                <a href="{{ route('surats.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            @endif

                            <button type="submit" class="btn" style="background-color: #DC143C; color: white; border: none;">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar-range me-1"></i>Tanggal
                        </label>

                        <input type="date" 
                               class="form-control" 
                               name="tanggal"
                               value="{{ request('tanggal') }}"
                               onchange="document.getElementById('searchForm').submit()">
                    </div>
                </div>
            </form>
        </div>

        <!-- Results Info -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <span class="text-muted">
                    Menampilkan {{ $surats->firstItem() ?? 0 }} - {{ $surats->lastItem() ?? 0 }} 
                    dari {{ $surats->total() }} surat
                </span>
            </div>

            <div>
                <select class="form-select form-select-sm" style="width:auto" onchange="changePerPage(this.value)">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per halaman</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle custom-table">
                <thead style="background-color: #FFD700;">
                    <tr>
                        <th width="5%">No</th>
                        <th>No Agenda SIUM</th>
                        <th>Nomor Surat</th>
                        <th>Tanggal Diterima</th>
                        <th>Hal</th>
                        <th>Isi Disposisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($surats as $index => $surat)
                        <tr>
                            <td class="text-center">{{ $surats->firstItem() + $index }}</td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #FFD700; color: #000;">{{ $surat->no_agenda_sium }}</span>
                            </td>
                            <td class="text-center">{{ $surat->nomor_surat }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($surat->tanggal_diterima)->format('d/m/Y') }}</td>

                            <td class="td-left"><strong>{{ Str::limit($surat->hal, 40) }}</strong></td>
                            <td class="td-left"><small class="text-muted">{{ Str::limit($surat->isi_disposisi, 50) }}</small></td>

                           

                            <!-- tombol aksi -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('surats.show', $surat->id) }}" 
                                       class="btn btn-sm"
                                       style="background-color: #FFD700; color: #000; border: 1px solid #FFD700;"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('surats.edit', $surat->id) }}" 
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete({{ $surat->id }})"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $surat->id }}" 
                                      method="POST"
                                      action="{{ route('surats.destroy', $surat->id) }}"
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size:3rem; color: #FFD700;"></i>
                                <p class="mt-3 mb-0 text-muted">
                                    Tidak ada data surat
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($surats->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Halaman {{ $surats->currentPage() }} dari {{ $surats->lastPage() }}
                </div>
                {{ $surats->appends(request()->except('page'))->links() }}
            </div>
        @endif
    </div>
</div>
@endsection


<style>
.custom-table th, .custom-table td {
    text-align: center !important;
    vertical-align: middle !important;
}
.td-left {
    text-align: left !important;
}
.custom-table thead th {
    font-weight: 600;
    color: #000;
}
</style>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Surat?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

function changePerPage(v) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', v);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}
</script>
@endsection