@extends('layouts.app')

@section('title', 'Tambah Surat')
@section('page-title', 'Tambah Surat Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">

            {{-- HEADER FORM --}}
            <div class="card-header bg-surat text-white">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Form Tambah Surat
                </h5>
            </div>

            <div class="card-body">
                <form action="{{ route('surats.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="no_agenda_sium" class="form-label">
                            No Agenda SIUM <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('no_agenda_sium') is-invalid @enderror" 
                               id="no_agenda_sium" 
                               name="no_agenda_sium" 
                               value="{{ old('no_agenda_sium') }}"
                               placeholder="Contoh: SIUM/001/2024"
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
                               value="{{ old('nomor_surat') }}"
                               placeholder="Contoh: B/123/IV/2024"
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
                               value="{{ old('tanggal_diterima', date('Y-m-d')) }}"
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
                               value="{{ old('hal') }}"
                               placeholder="Contoh: Undangan Rapat Koordinasi"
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
                                  placeholder="Tulis isi disposisi surat di sini..."
                                  required>{{ old('isi_disposisi') }}</textarea>
                        @error('isi_disposisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="dokumen" class="form-label">
                            <i class="bi bi-camera me-1"></i>Upload Foto Surat
                            <span class="badge bg-info">Bisa lebih dari 1</span>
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
                            Tekan <kbd>Ctrl</kbd> + Klik untuk pilih banyak file. Format: JPG, PNG, PDF. Max 10MB/file
                        </small>
                        @error('dokumen.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="file-preview" class="mt-3"></div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between border-top pt-3">
                        <a href="{{ route('surats.index') }}" class="btn btn-outline-surat">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-surat">
                            <i class="bi bi-save me-2"></i>Simpan Surat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- STYLE --}}
@section('styles')
<style>
    .bg-surat {
        background-color: #c8102e;
        border-bottom: none;
    }

    .bg-surat h5,
    .bg-surat i {
        color: #ffffff;
    }

    .card {
        border-radius: 6px;
        overflow: hidden;
    }

    .btn-surat {
        background-color: #c8102e;
        border-color: #c8102e;
        color: #fff;
    }

    .btn-surat:hover {
        background-color: #a50d26;
        border-color: #a50d26;
        color: #fff;
    }

    .btn-outline-surat {
        color: #c8102e;
        border: 1px solid #c8102e;
        background-color: transparent;
    }

    .btn-outline-surat:hover {
        background-color: #c8102e;
        color: #fff;
    }
</style>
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
        container.innerHTML = '<strong><i class="bi bi-check-circle me-2"></i>' + files.length + ' file dipilih:</strong>';
        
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
            item.className = 'd-flex align-items-center mb-2 pb-2 border-bottom';
            item.innerHTML = `
                <i class="bi ${icon} fs-4 me-3"></i>
                <div class="flex-grow-1">
                    <div><strong>${index + 1}. ${file.name}</strong></div>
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
