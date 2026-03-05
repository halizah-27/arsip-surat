@extends('layouts.app')

@section('title', 'Detail Surat')
@section('page-title', 'Detail Surat')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header"
             style="background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%); color: white; border-bottom: 3px solid #FFD700;">
                <h5 class="mb-0">
                    <i class="bi bi-file-text me-2"></i>Detail Surat</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="30%" class="fw-bold">No Agenda SIUM:</td>
                        <td>{{ $surat->no_agenda_sium }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Nomor Surat:</td>
                        <td>{{ $surat->nomor_surat }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tanggal Diterima:</td>
                        <td>{{ $surat->tanggal_diterima->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Hal:</td>
                        <td>{{ $surat->hal }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold align-top">Isi Disposisi:</td>
                        <td>
                            <div class="bg-light p-3 rounded">
                                {{ $surat->isi_disposisi }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold align-top">Dokumen Lampiran:</td>
                        <td>
                            @if($surat->dokumenSurats->count() > 0)
                                <div class="list-group">
                                    @foreach($surat->dokumenSurats as $index => $dokumen)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="d-flex align-items-start flex-grow-1">
                                                    @if($dokumen->tipe_file == 'pdf')
                                                        <i class="bi bi-file-pdf text-danger fs-3 me-3"></i>
                                                    @else
                                                        <i class="bi bi-file-image text-primary fs-3 me-3"></i>
                                                    @endif
                                                    <div class="flex-grow-1">
                                                        <div class="fw-semibold">{{ $index + 1 }}. {{ $dokumen->nama_file }}</div>
                                                        <small class="text-muted">
                                                            {{ strtoupper($dokumen->tipe_file) }} • {{ $dokumen->formatted_size }}
                                                        </small>
                                                        
                                                        {{-- Preview Thumbnail untuk Gambar --}}
                                                        @if(in_array($dokumen->tipe_file, ['jpg', 'jpeg', 'png', 'gif']))
                                                            <div class="mt-2">
                                                                <img src="{{ asset('storage/' . $dokumen->path_file) }}" 
                                                                     alt="{{ $dokumen->nama_file }}"
                                                                     class="img-thumbnail preview-thumbnail"
                                                                     style="max-width: 200px; max-height: 200px; cursor: pointer;"
                                                                     onclick="showImageModal('{{ asset('storage/' . $dokumen->path_file) }}', '{{ $dokumen->nama_file }}')"
                                                                     onerror="this.parentElement.innerHTML='<span class=\'badge bg-danger\'>Gambar tidak ditemukan</span>'">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 ms-3">
                                                    <a href="{{ route('surats.preview-dokumen', $dokumen) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       target="_blank"
                                                       title="Preview">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            onclick="confirmDeleteDokumen({{ $dokumen->id }})"
                                                            title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                    <form id="delete-dokumen-{{ $dokumen->id }}" 
                                                          action="{{ route('surats.delete-dokumen', $dokumen) }}" 
                                                          method="POST" 
                                                          class="d-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="badge bg-secondary">Tidak ada dokumen</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Diinput oleh:</td>
                        <td>{{ $surat->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Dibuat:</td>
                        <td>{{ $surat->created_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <a href="{{ route('surats.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <div class="d-flex gap-2">
                        @if($surat->dokumenSurats->count() > 0)
                            <a href="{{ route('surats.download-pdf', $surat) }}" 
                               class="btn btn-success"
                               title="Download semua jadi 1 PDF">
                                <i class="bi bi-file-pdf me-2"></i>Download PDF
                            </a>
                        @endif
                        <a href="{{ route('surats.edit', $surat) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                            <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                    </div>
                </div>

                <form id="delete-form" action="{{ route('surats.destroy', $surat) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal untuk Preview Gambar Full Size --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Preview Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete() {
    Swal.fire({
        title: 'Hapus Surat?',
        text: "Semua dokumen juga akan terhapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-3 shadow-lg',
            confirmButton: 'btn btn-danger px-4 me-2',
            cancelButton: 'btn btn-secondary px-4'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
}

function confirmDeleteDokumen(id) {
    Swal.fire({
        title: 'Hapus Dokumen?',
        text: "Dokumen akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-3 shadow-lg',
            confirmButton: 'btn btn-danger px-4 me-2',
            cancelButton: 'btn btn-secondary px-4'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-dokumen-' + id).submit();
        }
    });
}

function showImageModal(imageSrc, imageName) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalLabel').textContent = imageName;
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}
</script>

<style>
.swal2-actions {
    gap: 10px !important;
}
.swal2-styled.btn {
    margin: 0 !important;
}
.preview-thumbnail {
    transition: transform 0.2s;
}
.preview-thumbnail:hover {
    transform: scale(1.05);
}
</style>
@endsection