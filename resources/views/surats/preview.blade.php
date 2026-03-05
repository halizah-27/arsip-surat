@extends('layouts.app')

@section('title', 'Preview Dokumen')
@section('page-title', 'Preview Dokumen')

@section('content')
<div class="container">
    <a href="{{ route('surats.show', $surat->id) }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    @if($surat->dokumenSurats->count() == 0)
        <div class="alert alert-warning">
            Tidak ada dokumen untuk surat ini.
        </div>
    @endif

    @foreach($surat->dokumenSurats as $dokumen)
        <div class="mb-5">
            <h5>Dokumen {{ $loop->iteration }} : {{ $dokumen->nama_file }}</h5>

            @php
                $ext = strtolower($dokumen->tipe_file);
                $fileUrl = asset('storage/'.$dokumen->path_file);
            @endphp

            {{-- Jika PDF --}}
            @if($ext === 'pdf')
                <iframe src="{{ $fileUrl }}" width="100%" height="700px" style="border: none;"></iframe>

            {{-- Jika Gambar --}}
            @elseif(in_array($ext, ['jpg','jpeg','png']))
                <img src="{{ $fileUrl }}" class="img-fluid border" style="width:100%; max-width:900px;">

            @else
                <div class="alert alert-danger">
                    File tidak dapat ditampilkan.
                </div>
            @endif

            <hr>
        </div>
    @endforeach
</div>
@endsection
