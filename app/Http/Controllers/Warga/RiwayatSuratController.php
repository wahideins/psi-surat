<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use App\Services\SupabaseStorageService;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class RiwayatSuratController extends Controller
{
    protected $auth;
    protected $firestore;
    protected $supabase;

    public function __construct(FirebaseAuth $auth, FirestoreServices $firestore, SupabaseStorageService $supabase)
    {
        $this->auth = $auth;
        $this->firestore = $firestore;
        $this->supabase = $supabase;
    }

public function tampilkanHalaman(Request $request)
{
    $session = Session::get('user');

    if (!$session || empty($session->uid)) {
        return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
    }

    $uid = $session->uid;

    // Ambil semua surat
    $surat = collect($this->firestore->getSurat($uid));

    // ==== FILTER STATUS ====
    $filterStatus = $request->get('status');

    if (!empty($filterStatus)) {
        $surat = $surat->filter(function ($item) use ($filterStatus) {
            return strtolower($item['status'] ?? '') === strtolower($filterStatus);
        });
    }

    // ==== SORT TANGGAL DESC ====
    $surat = $surat
        ->sortByDesc(function ($item) {
            return Carbon::parse($item['tanggalPengajuan']);
        })
        ->values();

    // ==== PAGINATION MANUAL ====
    $perPage = 5;
    $page = request()->get('page', 1);

    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $surat->forPage($page, $perPage),
        $surat->count(),
        $perPage,
        $page,
        [
            'path' => url()->current(),
            'query' => request()->query()
        ]
    );

    return view('warga.riwayatSurat', [
        'surat' => $paginator,
        'filterStatus' => $filterStatus
    ]);
}


    public function previewSurat($id)
    {
        $session = Session::get('user');

        if (!$session || empty($session->uid)) {
            return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
        }

        $uid = $session->uid;
        $dataSurat = $this->firestore->getSuratById($uid, $id);

        if (!$dataSurat) {
            return redirect()->route('riwayatSurat')->withErrors('Data surat tidak ditemukan.');
        }

        $biodata = $dataSurat['dataPemohon'][0] ?? [];
        $data = [
            'biodata' => $biodata,
            'kategori' => $dataSurat['kategori'] ?? '-',
            'keperluan' => $dataSurat['keperluan'] ?? '-',
            'tanggal' => date('d F Y', strtotime($dataSurat['tanggalPengajuan'] ?? now())),
        ];

        // Simpan sementara agar bisa digunakan saat cetak
        Session::put('preview_surat', $data);

        return view('warga.previewSurat', $data);
    }


    public function detailSurat($suratUID)
    {
        $collection = 'surat';
        $surat = $this->firestore->getDocument($collection, $suratUID);

        return view('warga.detailSurat', compact('surat'));
    }

    public function uploadSigned(Request $request, $id)
    {
        $request->validate([
            'signed_file' => 'required|mimes:pdf|max:5000'
        ]);

        $file = $request->file('signed_file');

        // --- 1. Simpan file sementara ke storage lokal ---
        Storage::disk('local')->makeDirectory('temp');

        $tempPath = Storage::disk('local')->putFile('temp', $file);

        $fullPath = Storage::disk('local')->path($tempPath);

        \Log::info("Upload Signed Surat → Temp File: " . $fullPath);

        // --- 2. Tentukan folder dan nama file di Supabase ---
        $fileName = 'surat_signed/' . uniqid('signed_') . '.' . $file->getClientOriginalExtension();

        // --- 3. Upload ke Supabase ---
        $uploadedUrl = $this->supabase->upload($fullPath, $fileName);

        // --- 4. Hapus file lokal setelah upload ---
        Storage::disk('local')->delete($tempPath);

        // Jika gagal upload
        if (!$uploadedUrl) {
            return back()->with('error', 'Gagal upload surat ke server.');
        }

        // --- 5. Simpan URL ke Firestore ---
        $this->firestore->addOrUpdateDocument('surat', $id, [
            'pdfUrl' => $uploadedUrl,
            'status' => 'menunggu_persetujuan',
            'updated_at' => now()
        ]);
        return back()->with('success', 'Surat berhasil diupload.');
    }

    public function hapusSurat($suratUID)
    {
        $this->firestore->deleteDocument('surat', $suratUID);
        return back()->with('success', 'Draft surat berhasil dihapus.');
    }


}
