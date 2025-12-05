<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use App\Services\SupabaseStorageService;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

use TCPDF;

class AjukanSuratController extends Controller
{
    protected $auth;
    protected $firestore;
    protected $supabase;
    protected $realtime;

    public function __construct(FirebaseAuth $auth, FirestoreServices $firestore, SupabaseStorageService $supabase, RealtimeServices $realtime)
    {
        $this->auth = $auth;
        $this->firestore = $firestore;
        $this->supabase = $supabase;
        $this->realtime = $realtime;
    }

    public function tampilkanHalaman()
    {
        $session = Session::get('user');

        if (!$session || empty($session->uid)) {
            return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
        }

        $uid = $session->uid;

        // Biodata default
        $biodata = $this->firestore->getUser($uid);

        // Tambahan: daftar keluarga
        $anggota = $this->firestore->getByField('users', 'kepalaKeluargaUid', $uid);

        return view('warga.ajukanSurat', compact('biodata', 'anggota'));
    }


    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required',
        ]);

        $session = Session::get('user');
        $uid = $session->uid;
        // Ambil default biodata (kepala keluarga)
        $defaultBiodata = $this->firestore->getUser($uid);

        // Jika memilih anggota keluarga dari dropdown
        if ($request->filled('pengajuData')) {
            $biodata = json_decode($request->pengajuData, true);
        } else {
            $biodata = $defaultBiodata;
        }

        $namaRT = '';
        $namaRW = '';

        $suratUID = 'surat-'.now()->timestamp;

        $suratData = [
            'suratUID' => $suratUID,
            'dataPemohon' => $biodata,
            'kategori' => $validated['kategori'],
            'keperluan' => $request->input('keperluan'),
            'pembuatId'=> $biodata['uid'],
            'status' => 'draft',
            'diSetujuiRT' => false,
            'diSetujuiRW' => false,
            'tanggalPengajuan' => now()->toDateTimeString(),
        ];

        $this->firestore->addOrUpdateDocument('surat', $suratData['suratUID'], $suratData); // Menyimpan ke Firestore Firebase
                
        $this->realtime->set("surat/{$suratUID}", $suratData); //Menyimpan ke Realtime Firebase

        $pdfUrl = $this->generateAndStorePdf($suratData);

        $collection = 'surat';
        $surat = $this->firestore->getDocument($collection, $suratUID);

        return redirect()->route('warga.detailSurat', ['suratUID' => $suratUID]);


    }

public function generateAndStorePdf(array $suratData)
{
    $biodata = $suratData['dataPemohon'] ?? null;

    /**
     * ===============================
     * 1. RENDER HALAMAN UTAMA
     * ===============================
     */
    $html = View::make('warga/previewSurat', [
        'data'      => $suratData,
        'biodata'   => $biodata,
        'kategori'  => $suratData['kategori'] ?? '-',
    ])->render();

    /**
     * ===============================
     * 2. RENDER HALAMAN LAMPIRAN
     * ===============================
     * Gunakan view terpisah agar rapi
     */
    $lampiranHtml = View::make('warga/previewLampiranSurat', [
        'data'      => $suratData,
        'biodata'   => $biodata,
    ])->render();


    /**
     * ===============================
     * 3. BUAT PDF
     * ===============================
     */
    $pdf = new TCPDF();
    $pdf->SetCreator('Laravel');
    $pdf->SetAuthor('Sistem Surat Online');
    $pdf->SetTitle('Surat Keterangan');
    $pdf->setPrintFooter(false);
    $pdf->setPrintHeader(false);

    // NON AKTIF AUTO PAGE BREAK (supaya view mu fleksibel)
    $pdf->SetAutoPageBreak(false, 0);


    /**
     * ===============================
     * 4. HALAMAN 1 — SURAT UTAMA
     * ===============================
     */
    $pdf->AddPage();
    $pdf->writeHTML($html, true, false, true, false, '');


    /**
     * ===============================
     * 5. HALAMAN 2 — LAMPIRAN
     * ===============================
     */
    $pdf->AddPage();
    $pdf->writeHTML($lampiranHtml, true, false, true, false, '');


    /**
     * ===============================
     * 6. SIMPAN FILE PDF
     * ===============================
     */
    $fileName = 'surat_' . $suratData['suratUID'] . '.pdf';
    $tempPath = storage_path('app/temp/' . $fileName);

    if (!is_dir(dirname($tempPath))) {
        mkdir(dirname($tempPath), 0777, true);
    }

    $pdf->Output($tempPath, 'F');


    /**
     * ===============================
     * 7. UPLOAD KE SUPABASE
     * ===============================
     */
    $publicUrl = $this->supabase->upload($tempPath, 'surat/' . $fileName);

    @unlink($tempPath);

    if ($publicUrl) {
        $this->firestore->addOrUpdateDocument('surat', $suratData['suratUID'], [
            'pdfUrl' => $publicUrl,
        ]);
    }

    return $publicUrl;
}



}
