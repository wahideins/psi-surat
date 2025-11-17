<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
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

    public function __construct(FirebaseAuth $auth, FirestoreServices $firestore, SupabaseStorageService $supabase)
    {
        $this->auth = $auth;
        $this->firestore = $firestore;
        $this->supabase = $supabase;
    }

    public function tampilkanHalaman()
    {
        $session = Session::get('user');

        if (!$session || empty($session->uid)) {
            return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
        }

        $uid = $session->uid;
        $biodata = $this->firestore->getUser($uid);

        return view('warga.ajukanSurat', compact('biodata'));
    }

    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required',
        ]);

        $session = Session::get('user');
        $uid = $session->uid;
        $biodata = $this->firestore->getUser($uid);
        $namaRT = '';
        $namaRW = '';

        $suratUID = 'surat-'.now()->timestamp;

        $suratData = [
            'suratUID' => $suratUID,
            'dataPemohon' => $biodata,
            'kategori' => $validated['kategori'],
            'keperluan' => $request->input('keperluan'),
            'pembuatId'=> $biodata['uid'],
            'status' => 'menunggu_persetujuan',
            'tanggalPengajuan' => now()->toDateTimeString(),
        ];

        $this->firestore->addOrUpdateDocument('surat', $suratData['suratUID'], $suratData);

        $pdfUrl = $this->generateAndStorePdf($suratData);

        return redirect()->route('ajukanSurat')
            ->with('success', 'Surat berhasil dikirim')
            ->with('pdf_url', $pdfUrl);
    }

    public function generateAndStorePdf(array $suratData)
    {
        $biodata = $suratData['dataPemohon'] ?? null;

        // Render HTML dari view
        $html = View::make('warga/previewSurat', [
            'data' => $suratData,
            'biodata' => $biodata,
            'kategori' => $suratData['kategori'] ?? '-',
        ])->render();

        // Buat file PDF sementara
        $pdf = new TCPDF();
        $pdf->SetCreator('Laravel');
        $pdf->SetAuthor('Sistem Surat Online');
        $pdf->SetTitle('Surat Keterangan');
        $pdf->setPrintFooter(false);
        $pdf->setPrintHeader(false);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

        $fileName = 'surat_' . $suratData['suratUID'] . '.pdf';
        $tempPath = storage_path('app/temp/' . $fileName);

        if (!is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        $pdf->Output($tempPath, 'F');

        // Upload ke Supabase
        $publicUrl = $this->supabase->upload($tempPath, 'surat/' . $fileName);

        // Hapus file lokal setelah upload
        @unlink($tempPath);

        // Simpan URL ke Firestore
        if ($publicUrl) {
            $this->firestore->addOrUpdateDocument('surat', $suratData['suratUID'], [
                'pdfUrl' => $publicUrl,
            ]);
        }

        return $publicUrl;
    }


}
