<?php

namespace App\Http\Controllers\Kelurahan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RiwayatRTRWController extends Controller
{
    protected $firestore;

    public function __construct(FirestoreServices $firestore)
    {
        $this->firestore = $firestore;
    }

    public function index()
    {
        try {
            // Ambil semua riwayat
            $riwayat = $this->firestore->getCollectionData('riwayat_rtrw');

            // Ambil semua users (untuk mapping UID → nama)
            $users = $this->firestore->getCollectionData('users');
            $mapUsers = [];
            foreach ($users as $u) {
                if (!empty($u['id'])) {
                    $mapUsers[$u['id']] = $u['nama'] ?? 'Tidak diketahui';
                }
            }

            // Tambahkan nama pengganti (resolve UID)
            foreach ($riwayat as &$item) {
                $uidPengganti = $item['digantikan_oleh'] ?? null;
                $item['nama_pengganti'] = $uidPengganti && isset($mapUsers[$uidPengganti])
                    ? $mapUsers[$uidPengganti]
                    : '-';
            }

            // Pisahkan berdasarkan tipe
            $riwayatRT = array_filter($riwayat, fn($r) => ($r['tipe'] ?? '') === 'rt');
            $riwayatRW = array_filter($riwayat, fn($r) => ($r['tipe'] ?? '') === 'rw');

            // Urutkan dari terbaru
            usort($riwayatRT, fn($a, $b) => strtotime($b['created_at'] ?? 'now') <=> strtotime($a['created_at'] ?? 'now'));
            usort($riwayatRW, fn($a, $b) => strtotime($b['created_at'] ?? 'now') <=> strtotime($a['created_at'] ?? 'now'));

            return view('kelurahan.riwayatRTRW', compact('riwayatRT', 'riwayatRW'));
        } catch (\Throwable $e) {
            Log::error('Gagal memuat riwayat RTRW: ' . $e->getMessage());
            return back()->withErrors('Gagal memuat data riwayat.');
        }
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
        'signedPdfUrl' => $uploadedUrl,
        'status' => 'selesai',
        'updated_at' => now()
    ]);

    return back()->with('success', 'Surat berhasil diupload.');
}


}
