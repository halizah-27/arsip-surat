<?php
namespace App\Http\Controllers;
use App\Models\Surat;
use App\Models\DokumenSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $query = Surat::with(['user', 'dokumenSurats']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_agenda_sium', 'like', "%$search%")
                  ->orWhere('nomor_surat', 'like', "%$search%")
                  ->orWhere('hal', 'like', "%$search%")
                  ->orWhere('isi_disposisi', 'like', "%$search%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_diterima', $request->tanggal);
        }

        $query->orderBy('tanggal_diterima', 'desc')->orderBy('created_at', 'desc');
        $surats = $query->paginate($request->per_page ?? 10)->withQueryString();

        return view('surats.index', compact('surats'));
    }

    public function create()
    {
        return view('surats.create');
    }
  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_agenda_sium' => 'required|string|max:255|unique:surats,no_agenda_sium',
            'nomor_surat' => 'required|string|max:255',
            'tanggal_diterima' => 'required|date',
            'hal' => 'required|string|max:255',
            'isi_disposisi' => 'required|string',
            'dokumen.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $validated['user_id'] = auth()->id();
        unset($validated['dokumen']);
        $surat = Surat::create($validated);

        if ($request->hasFile('dokumen')) {
            foreach ($request->file('dokumen') as $index => $file) {
                $path = $file->store('dokumen-surat', 'public');
                $ext = strtolower($file->getClientOriginalExtension());

                DokumenSurat::create([
                    'surat_id' => $surat->id,
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $ext,
                    'ukuran_file' => $file->getSize(),
                    'urutan' => $index + 1,
                ]);
            }
        }

        return redirect()->route('surats.index')->with('success', 'Surat berhasil ditambahkan!');
    }

    public function show(Surat $surat)
    {
        $surat->load('dokumenSurats');
        return view('surats.show', compact('surat'));
    }

    
    public function edit(Surat $surat)
    {
        $surat->load('dokumenSurats');
        return view('surats.edit', compact('surat'));
    }

    
    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'no_agenda_sium' => 'required|string|max:255|unique:surats,no_agenda_sium,' . $surat->id,
            'nomor_surat' => 'required|string|max:255',
            'tanggal_diterima' => 'required|date',
            'hal' => 'required|string|max:255',
            'isi_disposisi' => 'required|string',
            'dokumen.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $validated['user_id'] = auth()->id();
        $surat->update($validated);

        if ($request->hasFile('dokumen')) {
            $lastUrutan = $surat->dokumenSurats()->max('urutan') ?? 0;

            foreach ($request->file('dokumen') as $i => $file) {
                $path = $file->store('dokumen-surat', 'public');
                $ext = strtolower($file->getClientOriginalExtension());

                DokumenSurat::create([
                    'surat_id' => $surat->id,
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $ext,
                    'ukuran_file' => $file->getSize(),
                    'urutan' => $lastUrutan + $i + 1,
                ]);
            }
        }

        return redirect()->route('surats.index')->with('success', 'Surat berhasil diperbarui!');
    }

    
    public function destroy(Surat $surat)
    {
        foreach ($surat->dokumenSurats as $dokumen) {
            Storage::disk('public')->delete($dokumen->path_file);
        }

        $surat->delete();
        return redirect()->route('surats.index')->with('success', 'Surat berhasil dihapus!');
    }

   
    public function preview(Surat $surat)
    {
        $surat->load(['dokumenSurats' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }]);

        return view('surats.preview', compact('surat'));
    }

    
    public function previewDokumen($id)
    {
        $dokumen = DokumenSurat::findOrFail($id);

        $path = storage_path("app/public/" . $dokumen->path_file);
        if (!file_exists($path)) {
            abort(404, "File tidak ditemukan!");
        }

        return response()->file($path);
    }

    
    public function previewSemuaDokumen($surat_id)
    {
        $surat = Surat::with(['dokumenSurats' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])->findOrFail($surat_id);

        return view('surats.preview-all', [
            'surat' => $surat,
            'dokumen' => $surat->dokumenSurats
        ]);
    }

   
    public function deleteDokumen(DokumenSurat $dokumen)
    {
        Storage::disk('public')->delete($dokumen->path_file);
        $dokumen->delete();

        return back()->with('success', 'Dokumen berhasil dihapus!');
    }


    public function downloadPdf(Surat $surat)
    {
        $surat->load('dokumenSurats');

        $pdf = Pdf::loadView('surats.pdf', compact('surat'))
            ->setPaper('a4', 'portrait')
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setOption('dpi', 150);

        $filename = 'Surat-' . str_replace('/', '-', $surat->no_agenda_sium) . '.pdf';
        return $pdf->download($filename);
    }

    
    public function previewAll($id)
    {
        $surat = Surat::with(['dokumenSurats' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])->findOrFail($id);

        return view('surats.preview-all', compact('surat'));
    }

    
    public function cetakPdf($id)
    {
        $surat = Surat::with('dokumenSurats')->findOrFail($id);

        $pdf = Pdf::loadView('surats.pdf', [
            'surat' => $surat
        ])->setPaper('a4', 'portrait');

        $filename = 'Surat-' . str_replace('/', '-', $surat->no_agenda_sium) . '.pdf';
        return $pdf->stream($filename);
    }

   
    public function previewSemuaDokumenPdf($id)
    {
        $surat = Surat::with(['dokumenSurats' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])->findOrFail($id);

        $gambar = $surat->dokumenSurats->filter(function ($d) {
            return in_array(strtolower($d->tipe_file), ['jpg', 'jpeg', 'png']);
        });

        if ($gambar->isEmpty()) {
            return back()->with('error', 'Tidak ada dokumen gambar yang bisa dicetak.');
        }

        $pdf = Pdf::loadView('surats.pdf-all', [
            'surat' => $surat,
            'gambar' => $gambar
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("Semua-Dokumen-{$surat->no_agenda_sium}.pdf");
    }
}
