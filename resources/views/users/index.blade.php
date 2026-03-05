@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
<div class="card shadow-sm">        
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Daftar User</h5>
        <a href="{{ route('users.create') }}" class="btn btn-light">
            <i class="bi bi-plus-circle me-2"></i>Tambah User Baru
        </a>
    </div>
    <div class="card-body">
        @if($users->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead style="background-color: #FFD700;">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama</th>
                        <th width="30%">Email</th>
                        <th width="15%">Role</th>
                        <th width="15%">Bergabung</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr>
                        <td class="text-center">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar-sm text-white rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; background-color: #DC143C;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <strong>{{ $user->name }}</strong>
                            </div>
                        </td>
                        <td>
                            <i class="bi bi-envelope me-1 text-muted"></i>
                            {{ $user->email }}
                        </td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge" style="background-color: #DC143C; color: white;">
                                    <i class="bi bi-shield-fill-check"></i> Admin
                                </span>
                            @else
                                <span class="badge" style="background-color: #FFD700; color: #000;">
                                    <i class="bi bi-person-badge"></i> SDM
                                </span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $user->created_at->format('d M Y') }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('users.show', $user) }}" 
                                   class="btn btn-sm"
                                   style="background-color: #FFD700; color: #000; border: 1px solid #FFD700;"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user) }}" 
                                   class="btn btn-sm btn-outline-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDelete('{{ $user->id }}')"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @else
                                <button type="button" 
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled
                                        title="Tidak bisa hapus diri sendiri">
                                    <i class="bi bi-lock"></i>
                                </button>
                                @endif
                            </div>
                            <form id="delete-form-{{ $user->id }}" 
                                  action="{{ route('users.destroy', $user) }}" 
                                  method="POST" 
                                  class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $users->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size: 4rem; color: #FFD700;"></i>
            <p class="mt-3 text-muted">Belum ada user. Silakan tambah user baru.</p>
            <a href="{{ route('users.create') }}" class="btn" style="background-color: #DC143C; color: white; border: none;">
                <i class="bi bi-plus-circle me-2"></i>Tambah User Pertama
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Info Card -->
<div class="card shadow-sm mt-4">
    <div class="card-header" style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
        <h6 class="mb-0">
            <i class="bi bi-bar-chart me-2"></i>Statistik User
        </h6>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h3 class="mb-2" style="color: #FFD700;">{{ $users->total() }}</h3>
                    <p class="text-muted mb-0">Total User</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h3 class="mb-2" style="color: #DC143C;">
                        {{ \App\Models\User::where('role', 'admin')->count() }}
                    </h3>
                    <p class="text-muted mb-0">Admin</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h3 class="mb-2" style="color: #FFD700;">
                        {{ \App\Models\User::where('role', 'sdm')->count() }}
                    </h3>
                    <p class="text-muted mb-0">SDM</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus User?',
        text: "User yang dihapus tidak dapat dikembalikan!",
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
</script>
@endsection