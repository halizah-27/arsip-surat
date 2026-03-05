<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Semua Dokumen - Surat {{ $surat->nomor_surat }}</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            background: #f1f1f1;
            font-family: Arial, sans-serif;
        }

        .container-center {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .doc-box {
            margin-bottom: 40px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fff;
        }

        .doc-box h3 {
            margin-bottom: 15px;
        }

        img, iframe {
            width: 100%;
            border-radius: 8px;
        }

        img {
            max-height: 1300px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="container-center">

    <h2 style="text-align:center; margin-bottom: 30px;">
        Preview Semua Dokumen - Surat {{ $surat->nomor_surat }}
    </h2>

    @if ($dokumen->count() == 0)
        <div style="padding: 20px; background: #ffeeba; text-align:center; border-radius: 8px;">
            Tidak ada dokumen yang diupload.
        </div>
    @endif

    @foreach ($dokumen as $file)
        @php
            $ext = strtolower(pathinfo($file->nama_file, PATHINFO_EXTENSION));
        @endphp

        <div class="doc-box">
            <h3>Dokumen {{ $file->urutan }}</h3>

            {{-- IMAGE PREVIEW --}}
            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                <img src="{{ asset('storage/' . $file->path_file) }}" alt="Dokumen Gambar">
            @endif

            {{-- PDF PREVIEW --}}
            @if ($ext === 'pdf')
                <iframe src="{{ asset('storage/' . $file->path_file) }}" height="900px"></iframe>
            @endif

            {{-- FILE TIDAK DIDUKUNG --}}
            @if (!in_array($ext, ['jpg','jpeg','png','gif','webp','pdf']))
                <p>File tidak bisa dipreview: <strong>{{ $file->nama_file }}</strong></p>
                <a href="{{ asset('storage/' . $file->path_file) }}" download>
                    Download File
                </a>
            @endif

        </div>

    @endforeach

</div>

</body>
</html>
