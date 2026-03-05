@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Card Surat Masuk -->
    <div class="col-xl-4 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Surat Masuk</p>
                        <h2 class="mb-0 fw-bold" style="color: #FFD700;">{{ $totalSuratMasuk }}</h2>
                        <small class="text-muted">Surat yang diterima</small>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: rgba(255, 215, 0, 0.1);">
                        <i class="bi bi-envelope-fill" style="font-size: 2.5rem; color: #FFD700;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Arsip -->
    <div class="col-xl-4 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Arsip</p>
                        <h2 class="mb-0 fw-bold" style="color: #FFD700;">{{ $totalArsip }}</h2>
                        <small class="text-muted">Seluruh dokumen</small>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: rgba(255, 215, 0, 0.1);">
                        <i class="bi bi-folder-fill" style="font-size: 2.5rem; color: #FFD700;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total User -->
    <div class="col-xl-4 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total User</p>
                        <h2 class="mb-0 fw-bold" style="color: #FFD700;">{{ $totalUser }}</h2>
                        <small class="text-muted">Pengguna aktif</small>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: rgba(255, 215, 0, 0.1);">
                        <i class="bi bi-people-fill" style="font-size: 2.5rem; color: #FFD700;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Surat Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center" 
                 style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Surat Terbaru
                </h5>
                <a href="{{ route('surats.index') }}" class="btn btn-light btn-sm">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                @php
                    $recentSurats = \App\Models\Surat::latest()->take(10)->get();
                @endphp

                @if($recentSurats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">No Agenda SIUM</th>
                                <th width="18%">Nomor Surat</th>
                                <th width="25%">Hal</th>
                                <th width="12%">Tanggal Diterima</th>
                                <th width="15%">Isi Disposisi</th>
                                <th width="10%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSurats as $index => $surat)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge" style="background-color: #FFD700; color: #000;">{{ $surat->no_agenda_sium }}</span>
                                </td>
                                <td>{{ $surat->nomor_surat }}</td>
                                <td>
                                    <strong>{{ Str::limit($surat->hal, 50) }}</strong>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $surat->tanggal_diterima->format('d/m/Y') }}
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($surat->isi_disposisi, 40) }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background-color: #28a745; color: white;">
                                        <i class="bi bi-check-circle me-1"></i>Tersimpan
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-2">Belum ada data surat</p>
                    <a href="{{ route('surats.create') }}" class="btn btn-sm" style="background-color: #DC143C; color: white; border: none;">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Surat Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistik Bulan Ini -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
                <h6 class="mb-0">
                    <i class="bi bi-calendar-month me-2"></i>Statistik Bulan Ini
                </h6>
            </div>
            <div class="card-body">
                @php
                    $suratBulanIni = \App\Models\Surat::whereMonth('tanggal_diterima', now()->month)
                                                       ->whereYear('tanggal_diterima', now()->year)
                                                       ->count();
                @endphp
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Surat Bulan {{ now()->format('F Y') }}</p>
                        <h3 class="mb-0 fw-bold" style="color: #FFD700;">{{ $suratBulanIni }}</h3>
                    </div>
                    <i class="bi bi-graph-up" style="font-size: 3rem; opacity: 0.3; color: #FFD700;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
                <h6 class="mb-0">
                    <i class="bi bi-person-badge me-2"></i>Informasi Akun
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <i class="bi bi-person-circle me-2" style="color: #DC143C;"></i>
                    <strong>Nama:</strong> {{ Auth::user()->name }}
                </div>
                <div class="mb-2">
                    <i class="bi bi-envelope me-2" style="color: #DC143C;"></i>
                    <strong>Email:</strong> {{ Auth::user()->email }}
                </div>
                <div class="mb-2">
                    <i class="bi bi-shield-check me-2" style="color: #DC143C;"></i>
                    <strong>Role:</strong> 
                    <span class="badge" style="background-color: #FFD700; color: #000;">{{ ucfirst(Auth::user()->role) }}</span>
                </div>
                <div>
                    <i class="bi bi-calendar-event me-2" style="color: #DC143C;"></i>
                    <strong>Login Terakhir:</strong> {{ now()->format('d M Y H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection