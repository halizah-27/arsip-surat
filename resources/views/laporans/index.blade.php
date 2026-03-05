@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan Surat')

@section('content')

<style>
/* tombol tampilkan laporan */
.btn-merah-terang {
    background-color: #dc3545;
    border-color: #dc3545;
    color: #fff;
}
.btn-merah-terang:hover {
    background-color: #c82333;
    border-color: #c82333;
}

/* judul laporan */
.judul-merah {
    color: #dc3545;
}

/* dropdown hitam (tidak biru saat digeser) */
.dropdown-hitam .dropdown-item {
    color: #000;
}
.dropdown-hitam .dropdown-item:hover,
.dropdown-hitam .dropdown-item:focus,
.dropdown-hitam .dropdown-item.active {
    background-color: #000 !important;
    color: #fff !important;
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold judul-merah">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>
                        Laporan Surat Bulan {{ $namaBulan[$bulan] }} {{ $tahun }}
                    </h5>
                </div>

                <div class="card-body">

                    <!-- FILTER -->
                    <div class="row g-3 mb-4">

                        <!-- BULAN -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Pilih Bulan</label>
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark btn-lg dropdown-toggle w-100 text-start"
                                        type="button" data-bs-toggle="dropdown">
                                    {{ $namaBulan[$bulan] }}
                                </button>
                                <ul class="dropdown-menu w-100 dropdown-hitam">
                                    @foreach($namaBulan as $key => $nama)
                                        <li>
                                            <a class="dropdown-item {{ $bulan == $key ? 'active' : '' }}"
                                               href="{{ route('laporans.index', ['bulan' => $key, 'tahun' => $tahun]) }}">
                                                {{ $nama }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- TAHUN -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Pilih Tahun</label>
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark btn-lg dropdown-toggle w-100 text-start"
                                        type="button" data-bs-toggle="dropdown">
                                    {{ $tahun }}
                                </button>
                                <ul class="dropdown-menu w-100 dropdown-hitam">
                                    @for($i = now()->year; $i >= now()->year - 5; $i--)
                                        <li>
                                            <a class="dropdown-item {{ $tahun == $i ? 'active' : '' }}"
                                               href="{{ route('laporans.index', ['bulan' => $bulan, 'tahun' => $i]) }}">
                                                {{ $i }}
                                            </a>
                                        </li>
                                    @endfor
                                </ul>
                            </div>
                        </div>

                        <!-- TOMBOL -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">&nbsp;</label>
                            <button type="button"
                                    onclick="window.location.reload()"
                                    class="btn btn-merah-terang btn-lg w-100">
                                <i class="bi bi-search me-1"></i> Tampilkan Laporan
                            </button>
                        </div>

                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="d-flex gap-2 mb-3">
                        <a href="{{ route('laporans.print', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                           target="_blank"
                           class="btn btn-success">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </a>

                        <button type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#generatePdfModal">
                            <i class="bi bi-file-pdf me-1"></i> Generate PDF
                        </button>
                    </div>

                    <!-- TABEL -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th>No Agenda</th>
                                    <th>Nomor Surat</th>
                                    <th>Hal</th>
                                    <th>Tanggal Diterima</th>
                                    <th>Isi Disposisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($surats as $index => $surat)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $surat->no_agenda_sium ?? '-' }}</td>
                                        <td>{{ $surat->nomor_surat ?? '-' }}</td>
                                        <td>{{ $surat->hal ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($surat->tanggal_diterima)->format('d/m/Y') }}</td>
                                        <td>{{ $surat->isi_disposisi ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Tidak ada surat
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PDF -->
<div class="modal fade" id="generatePdfModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('laporans.generate') }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-file-pdf me-2"></i> Generate Laporan PDF
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <p>Generate laporan PDF untuk periode terpilih?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Generate PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
