@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
                <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Detail User</h5>
            </div>
            <div class="card-body">
                <!-- User Avatar & Info -->
                <div class="text-center mb-4">
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                             alt="Profile Photo" 
                             class="rounded-circle mx-auto"
                             style="width: 100px; height: 100px; object-fit: cover; border: 4px solid #FFD700;">
                    @else
                        <div class="user-avatar-lg text-white rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 3rem; background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); border: 4px solid #FFD700;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                    @if($user->role === 'admin')
                        <span class="badge bg-danger mt-2" style="font-size: 0.95rem;">
                            <i class="bi bi-shield-fill-check"></i> Administrator
                        </span>
                    @else
                        <span class="badge bg-primary mt-2" style="font-size: 0.95rem;">
                            <i class="bi bi-person-badge"></i> Petugas SDM
                        </span>
                    @endif
                </div>

                <hr>

                <!-- User Details -->
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td width="35%" class="fw-bold text-muted">
                                <i class="bi bi-person me-2"></i>Nama Lengkap:
                            </td>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">
                                <i class="bi bi-envelope me-2"></i>Email:
                            </td>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">
                                <i class="bi bi-shield me-2"></i>Role:
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger">Administrator</span>
                                    <small class="text-muted d-block mt-1">Memiliki akses penuh ke semua fitur sistem</small>
                                @else
                                    <span class="badge bg-primary">Petugas SDM</span>
                                    <small class="text-muted d-block mt-1">Dapat mengelola arsip surat</small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">
                                <i class="bi bi-calendar-plus me-2"></i>Bergabung:
                            </td>
                            <td>
                                {{ $user->created_at->format('d F Y, H:i') }} WIB
                                <small class="text-muted d-block">({{ $user->created_at->diffForHumans() }})</small>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">
                                <i class="bi bi-clock-history me-2"></i>Terakhir Diupdate:
                            </td>
                            <td>{{ $user->updated_at->format('d F Y, H:i') }} WIB</td>
                        </tr>
                    </tbody>
                </table>

                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit User
                        </a>
                        @if($user->id !== auth()->id())
                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                            <i class="bi bi-trash me-2"></i>Hapus User
                        </button>
                        @else
                        <button type="button" class="btn btn-secondary" disabled title="Tidak bisa hapus diri sendiri">
                            <i class="bi bi-lock me-2"></i>Tidak Dapat Dihapus
                        </button>
                        @endif
                    </div>
                </div>

                <form id="delete-form" action="{{ route('users.destroy', $user) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        

        <!-- Surat Terbaru dari User -->
        @if($user->surats->count() > 0)
        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>Surat Terbaru yang Diinput
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No Agenda</th>
                                <th>Nomor Surat</th>
                                <th>Hal</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->surats()->latest()->take(5)->get() as $surat)
                            <tr>
                                <td>{{ $surat->no_agenda_sium }}</td>
                                <td>{{ $surat->nomor_surat }}</td>
                                <td>{{ Str::limit($surat->hal, 30) }}</td>
                                <td>{{ $surat->tanggal_diterima->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('surats.show', $surat) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($user->surats->count() > 5)
                <div class="text-center mt-3">
                    <a href="{{ route('surats.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua Surat ({{ $user->surats->count() }})
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete() {
    Swal.fire({
        title: 'Hapus User?',
        html: `
            <div class="text-start">
                <p><strong>Nama:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p class="text-danger mt-3">
                    <i class="bi bi-exclamation-triangle-fill"></i> 
                    <strong>Peringatan:</strong> Semua data surat yang diinput oleh user ini akan ikut terhapus!
                </p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        width: '500px'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
}
</script>
@endsection