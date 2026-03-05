@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('styles')
<style>
    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 45px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 5px;
        font-size: 18px;
        z-index: 10;
    }

    .password-toggle-btn:hover {
        color: #495057;
    }

    /* Sembunyikan tombol toggle yang dibuat otomatis oleh library */
    .password-wrapper .btn-outline-secondary,
    .password-wrapper+.btn,
    .password-wrapper~.btn,
    .mb-3>.btn-outline-secondary {
        display: none !important;
    }

    /* Custom card styling */
    .card {
        border: none;
        border-radius: 8px;
    }

    .card-header {
        background-color: #dc3545;
        color: white;
        border-radius: 8px 8px 0 0 !important;
        padding: 1rem 1.5rem;
        border: none;
    }

    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        padding: 0.625rem 0.875rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
    }

    .btn {
        border-radius: 6px;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
    }

    .btn-primary {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .btn-primary:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    .alert-info {
        background-color: #e7f3ff;
        border-color: #b3d9ff;
        color: #004085;
        border-radius: 6px;
    }

    .info-card {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
    }

    .info-card .card-body {
        padding: 1.25rem;
    }

    .text-danger {
        color: #dc3545 !important;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Form Edit User</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            autofocus>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">
                            Role <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('role') is-invalid @enderror"
                            id="role"
                            name="role"
                            required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="sdm" {{ old('role', $user->role) == 'sdm' ? 'selected' : '' }}>SDM</option>
                        </select>
                        @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Ganti Password (Opsional):</strong> Kosongkan jika tidak ingin mengubah password
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password Baru
                        </label>
                        <div class="password-wrapper">
                            <input type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                value=""
                                placeholder="Minimal 8 karakter (kosongkan jika tidak diganti)"
                                autocomplete="new-password">
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password')">
                                <i class="bi bi-eye" id="icon-password"></i>
                            </button>
                        </div>
                        @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password Baru
                        </label>
                        <div class="password-wrapper">
                            <input type="password"
                                class="form-control"
                                id="password_confirmation"
                                name="password_confirmation"
                                value=""
                                placeholder="Ketik ulang password baru"
                                autocomplete="new-password">
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation')">
                                <i class="bi bi-eye" id="icon-password_confirmation"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-4 mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="card info-card shadow-sm mt-3">
            <div class="card-body">
                <h6 class="text-muted mb-3">
                    <i class="bi bi-info-circle me-2"></i>Informasi User
                </h6>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">
                            <i class="bi bi-calendar-plus me-1"></i>
                            <strong>Dibuat:</strong> {{ $user->created_at->format('d M Y H:i') }}
                        </small>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">
                            <i class="bi bi-clock-history me-1"></i>
                            <strong>Terakhir diupdate:</strong> {{ $user->updated_at->format('d M Y H:i') }}
                        </small>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">
                            <i class="bi bi-file-text me-1"></i>
                            <strong>Total Surat Diinput:</strong> {{ $user->surats->count() }} surat
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById('icon-' + inputId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Validasi password match jika diisi
    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;

        // Hanya validasi jika password diisi
        if (password !== '' && password !== confirmation) {
            e.preventDefault();
            alert('Password dan Konfirmasi Password tidak sama!');
            return false;
        }
    });

    // Pastikan field password selalu kosong saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('password').value = '';
        document.getElementById('password_confirmation').value = '';
    });
</script>
@endsection