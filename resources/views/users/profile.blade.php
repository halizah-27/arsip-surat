@extends('layouts.app')

@section('title', 'Profil User')
@section('page-title', 'Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-xl-5">
        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Profile Card -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <!-- Profile Header -->
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block mb-3">
                        @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="Profile Photo"
                            class="rounded-circle"
                            style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #FFD700;">
                        @else
                        <div class="user-avatar text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                            style="width: 120px; height: 120px; background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); font-size: 2.5rem; border: 4px solid #FFD700;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        @endif

                        @if($user->id === auth()->id() || auth()->user()->role === 'admin')
                        <button type="button" class="btn btn-sm btn-warning rounded-circle position-absolute"
                            style="bottom: 0; right: 0; width: 36px; height: 36px; padding: 0;"
                            data-bs-toggle="modal" data-bs-target="#changePhotoModal">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                        @endif
                    </div>

                    <h3 class="mb-2">{{ $user->name }}</h3>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <span class="badge px-3 py-2" style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; font-size: 0.875rem;">
                        @if($user->role === 'admin')
                        <i class="bi bi-shield-fill-check me-1"></i> Administrator
                        @else
                        <i class="bi bi-person-badge me-1"></i> SDM
                        @endif
                    </span>
                </div>

                <!-- Profile Information -->
                <div class="border-top pt-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="text-muted small d-block mb-1">Status Akun</label>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Aktif
                            </span>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small d-block mb-1">Bergabung Sejak</label>
                            <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4 pt-4 border-top">
                    @if(auth()->user()->role === 'admin')
                    @if($user->id === auth()->id())
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning flex-fill">
                        <i class="bi bi-pencil-square me-2"></i>Edit Profil
                    </a>
                    @else
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning flex-fill">
                        <i class="bi bi-pencil-square me-2"></i>Edit User
                    </a>
                    @endif
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary flex-fill">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Photo Modal -->
<div class="modal fade" id="changePhotoModal" tabindex="-1" aria-labelledby="changePhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white;">
                <h5 class="modal-title" id="changePhotoModalLabel">
                    <i class="bi bi-camera me-2"></i>Ubah Foto Profil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.update-photo', $user) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="text-center mb-3">
                        @if($user->profile_photo)
                        <img id="preview-image" src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="Preview"
                            class="rounded-circle mb-3"
                            style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                        <div id="preview-initial" class="user-avatar text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 150px; height: 150px; background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); font-size: 3rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img id="preview-image" src="" alt="Preview" class="rounded-circle mb-3 d-none" style="width: 150px; height: 150px; object-fit: cover;">
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="profile_photo" class="form-label">Pilih Foto Baru</label>
                        <input type="file" class="form-control @error('profile_photo') is-invalid @enderror"
                            id="profile_photo" name="profile_photo" accept="image/*">
                        @error('profile_photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                    </div>

                    @if($user->profile_photo)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                        <label class="form-check-label text-danger" for="remove_photo">
                            <i class="bi bi-trash"></i> Hapus foto profil
                        </label>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('profile_photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImage = document.getElementById('preview-image');
                const previewInitial = document.getElementById('preview-initial');

                previewImage.src = e.target.result;
                previewImage.classList.remove('d-none');
                if (previewInitial) {
                    previewInitial.classList.add('d-none');
                }
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('remove_photo')?.addEventListener('change', function(e) {
        const fileInput = document.getElementById('profile_photo');
        if (e.target.checked) {
            fileInput.disabled = true;
            fileInput.required = false;
        } else {
            fileInput.disabled = false;
            fileInput.required = false;
        }
    });
</script>
@endpush
@endsection