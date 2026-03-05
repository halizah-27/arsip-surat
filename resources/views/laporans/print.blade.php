<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Surat - {{ $namaBulan[$bulan] }} {{ $tahun }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            padding: 15px;
            color: #000;
        }

        /* ================= KOP SURAT ================= */
        .kop-surat {
            text-align: center;
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
        }

        .kop-surat h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop-surat h3 {
            font-size: 14px;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop-surat h4 {
            font-size: 13px;
            font-weight: bold;
            margin: 8px 0 3px 0;
        }

        .kop-surat p {
            font-size: 11px;
            margin-top: 3px;
        }

        /* ================= TABLE DATA ================= */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 11px;
        }

        table.data-table th {
            background-color: #fff;
            color: #000;
            font-weight: bold;
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #000;
            font-size: 11px;
        }

        table.data-table td {
            border: 1px solid #000;
            padding: 6px 5px;
            text-align: left;
            vertical-align: top;
            font-size: 11px;
        }

        .text-center {
            text-align: center;
        }

        /* Lebar kolom */
        table.data-table th:nth-child(1),
        table.data-table td:nth-child(1) { 
            width: 4%;
            text-align: center;
        }
        
        table.data-table th:nth-child(2),
        table.data-table td:nth-child(2) { width: 15%; }
        
        table.data-table th:nth-child(3),
        table.data-table td:nth-child(3) { width: 13%; }
        
        table.data-table th:nth-child(4),
        table.data-table td:nth-child(4) { width: 25%; }
        
        table.data-table th:nth-child(5),
        table.data-table td:nth-child(5) { 
            width: 11%;
            text-align: center;
        }
        
        table.data-table th:nth-child(6),
        table.data-table td:nth-child(6) { width: 32%; }

        /* ================= FOOTER ================= */
        .footer-signature {
            margin-top: 35px;
            text-align: right;
        }

        .footer-signature p {
            margin: 3px 0;
            font-size: 11px;
        }

        .signature-space {
            margin: 55px 0 10px 0;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>KEPOLISIAN NEGARA REPUBLIK INDONESIA</h2>
        <h2>DAERAH JAWA BARAT</h2>
        <h3>RESOR PANGANDARAN</h3>
        <h4>LAPORAN DATA ARSIP SURAT</h4>
        <p>
            Jl. Raya Cijulang No. 69, Wonoharjo<br>
            Pangandaran, Jawa Barat 46396
        </p>
    </div>

    <!-- TABLE DATA -->
    <table class="data-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NO AGENDA SIUM</th>
                <th>NOMOR SURAT</th>
                <th>HAL</th>
                <th>TGL DITERIMA</th>
                <th>ISI DISPOSISI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($surats as $index => $surat)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $surat->no_agenda_sium ?? '-' }}</td>
                    <td>{{ $surat->nomor_surat ?? '-' }}</td>
                    <td>{{ $surat->hal ?? '-' }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($surat->tanggal_diterima)->format('d/m/Y') }}
                    </td>
                    <td>{{ $surat->isi_disposisi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; font-style: italic; color: #666;">
                        Tidak ada data surat pada periode ini
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER & SIGNATURE -->
    <div class="footer-signature">
        <p>Pangandaran, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
        <p><strong>Mengetahui,</strong></p>
        <p><strong>{{ strtoupper(Auth::user()->role ?? 'ADMIN') }}</strong></p>

        <div class="signature-space"></div>

        <p><strong><u>{{ strtoupper('ADHITIYA R N') }}</u></strong></p>
        <p>NRP.01110327{{ Auth::user()->nrp ?? '' }}</p>
    </div>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>

</body>
</html>