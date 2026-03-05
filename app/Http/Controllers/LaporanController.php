<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $surats = Surat::whereYear('tanggal_diterima', $tahun)
            ->whereMonth('tanggal_diterima', $bulan)
            ->orderBy('tanggal_diterima', 'desc')
            ->get();

        // Hitung total surat
        $totalSurat = $surats->count();

        return view('laporans.index', compact('surats', 'bulan', 'tahun', 'namaBulan', 'totalSurat'));
    }

    /**
     * Print laporan (untuk cetak)
     */
    public function print(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $surats = Surat::whereYear('tanggal_diterima', $tahun)
            ->whereMonth('tanggal_diterima', $bulan)
            ->orderBy('tanggal_diterima', 'desc')
            ->get();

        return view('laporans.print', compact('surats', 'bulan', 'tahun', 'namaBulan'));
    }

    /**
     * Generate PDF report - PORTRAIT A4
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
        ]);

        $bulan = $validated['bulan'];
        $tahun = $validated['tahun'];

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        // Ambil data surat berdasarkan bulan dan tahun
        $surats = Surat::whereYear('tanggal_diterima', $tahun)
            ->whereMonth('tanggal_diterima', $bulan)
            ->orderBy('tanggal_diterima', 'desc')
            ->get();

        $data = [
            'surats' => $surats,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulan' => $namaBulan,
            'total' => $surats->count(),
        ];

        // Generate PDF - UBAH KE PORTRAIT
        $pdf = Pdf::loadView('laporans.pdf', $data);
        $pdf->setPaper('a4', 'portrait');  // ← PORTRAIT, bukan landscape
        
        // Nama file dinamis: Laporan_Surat_Bulan_Januari_2025.pdf
        $filename = 'Laporan_Surat_Bulan_' . $namaBulan[$bulan] . '_' . $tahun . '.pdf';
        
        return $pdf->download($filename);
    }
}