@extends('layouts.app')

@section('title', 'Edit Surat')
@section('page-title', 'Edit Surat')

@section('styles')
<style>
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

    .form-control, .form-select, textarea.form-control {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        padding: 0.625rem 0.875rem;
    }

    .form-control:focus, .form-select:focus, textarea.form-control:focus {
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

    .list-group-item {
        border-radius: 6px;
        margin-bottom: 0.5rem;
        border: 1px solid #dee2e6;
    }

    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
        border-radius: 6px;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    kbd {
        background-color: #e9ecef;
        color: #495057;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 0.875rem;
    }

    .badge {
        border-radius: 4px;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Form Edit Surat</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('surats.update', $surat) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="no_agenda_sium" class="form-label">
                            No Agenda SIUM <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('no_agenda_sium') is-invalid @enderror" 
                               id="no_agenda_sium" 
                               name="no_agenda_sium" 
                               value="{{ old('no_agenda_sium', $surat->no_agenda_sium) }}"
                               required>
                        @error('no_agenda_sium')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nomor_surat" class="form-label">
                            Nomor Surat <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('nomor_surat') is-invalid @enderror" 
                               id="nomor_surat" 
                               name="nomor_surat" 
                               value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                               required>
                        @error('nomor_surat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_diterima" class="form-label">
                            Tanggal Diterima <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               class="form-control @error('tanggal_diterima') is-invalid @enderror" 
                               id="tanggal_diterima" 
                               name="tanggal_diterima" 
                               value="{{ old('tanggal_diterima', $surat->tanggal_diterima->format('Y-m-d')) }}"
                               required>
                        @error('tanggal_diterima')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hal" class="form-label">
                            Hal <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('hal') is-invalid @enderror" 
                               id="hal" 
                               name="hal" 
                               value="{{ old('hal', $surat->hal) }}"
                               required>
                        @error('hal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isi_disposisi" class="form-label">
                            Isi Disposisi <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('isi_disposisi') is-invalid @enderror" 
                                  id="isi_disposisi" 
                                  name="isi_disposisi" 
                                  rows="5"
                                  required>{{ old('isi_disposisi', $surat->isi_disposisi) }}</textarea>
                        @error('isi_disposisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($surat->dokumenSurats->count() > 0)
                    <div class="mb-3">
                        <label class="form-label">Dokumen Saat Ini ({{ $surat->dokumenSurats->count() }} file)</label>
                        <div class="list-group">
                            @foreach($surat->dokumenSurats as $dokumen)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-file-{{ $dokumen->tipe_file == 'pdf' ? 'pdf text-danger' : 'image text-primary' }} me-2 fs-5"></i>
                                        <small>{{ $dokumen->nama_file }}</small>
                                    </div>
                                    <a href="{{ route('surats.preview-dokumen', $dokumen) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       target="_blank">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label for="dokumen" class="form-label">
                            <i class="bi bi-camera me-1"></i>Tambah Foto Surat Baru (Opsional)
                            <span class="badge bg-info ms-2">Bisa lebih dari 1</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('dokumen.*') is-invalid @enderror" 
                               id="dokumen" 
                               name="dokumen[]"
                               accept=".jpg,.jpeg,.png,.pdf"
                               multiple
                               onchange="previewFiles()">
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-info-circle me-1"></i>
                            Tekan <kbd>Ctrl</kbd> + Klik untuk pilih banyak file. Max 10MB/file
                        </small>
                        @error('dokumen.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="file-preview" class="mt-2"></div>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-4 mt-4">
                        <a href="{{ route('surats.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Surat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewFiles() {
    const preview = document.getElementById('file-preview');
    const files = document.getElementById('dokumen').files;
    
    preview.innerHTML = '';
    
    if (files.length > 0) {
        const container = document.createElement('div');
        container.className = 'alert alert-success';
        container.innerHTML = '<strong><i class="bi bi-plus-circle me-2"></i>' + files.length + ' file baru akan ditambahkan:</strong>';
        
        const list = document.createElement('div');
        list.className = 'mt-2';
        
        Array.from(files).forEach((file, index) => {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileType = file.type;
            
            let icon = 'bi-file-image text-primary';
            if (fileType.includes('pdf')) {
                icon = 'bi-file-pdf text-danger';
            }
            
            const item = document.createElement('div');
            item.className = 'd-flex align-items-center mb-2';
            item.innerHTML = `
                <i class="bi ${icon} fs-5 me-2"></i>
                <div>
                    <div><strong>${file.name}</strong></div>
                    <small class="text-muted">${fileSize} MB</small>
                </div>
            `;
            
            list.appendChild(item);
        });
        
        container.appendChild(list);
        preview.appendChild(container);
    }
}
</script>
@endsection