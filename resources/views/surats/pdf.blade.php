<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $surat->no_agenda_sium }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: white;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        .page {
            width: 210mm;
            height: 297mm;
            page-break-after: always;
            position: relative;
            overflow: hidden;
            background: white;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .page img {
            width: 210mm;
            height: 297mm;
            object-fit: cover; /* FULL A4 */
            position: absolute;
            top: 0;
            left: 0;
        }
    </style>
</head>

<body>

@foreach($surat->dokumenSurats as $dokumen)

    @if(in_array($dokumen->tipe_file, ['jpg','jpeg','png']))
        <div class="page">
            <img src="{{ public_path('storage/' . $dokumen->path_file) }}">
        </div>
    @endif

@endforeach

</body>
</html>
