<?php

namespace App\Http\Controllers\RT;

use App\Http\Controllers\Controller;
use App\Services\FirestoreServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SuratRTController extends Controller
{
    protected $firestore;

    public function __construct(FirestoreServices $firestore)
    {
        $this->firestore = $firestore;
    }

public function index(Request $request)
{
    $session = Session::get('user');
    if (!$session || empty($session->uid)) {
        return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
    }

    $uid = $session->uid;
    $biodata = $this->firestore->getUser($uid);
    $nomorRT = $biodata['rt'];

    // Ambil filter
    $statusFilter = $request->get('status', 'all');

    // Ambil semua surat milik RT tertentu, selain draft
    $surat = collect($this->firestore->getByField('surat', 'dataPemohon.rt', $nomorRT))
        ->whereNotIn('status', 'draft');

    /**
     * ==============================
     * FILTER STATUS (PERBAIKAN)
     * ==============================
     */

    if ($statusFilter == 'menunggu_persetujuan') {
        $surat = $surat->where('status', 'menunggu_persetujuan');
    }

    if ($statusFilter == 'ditolak') {
        $surat = $surat->where('status', 'ditolak');
    }

    // ⭐ FILTER "DISETUJUI" PAKAI FIELD diSetujuiRT
    if ($statusFilter == 'selesai') {
        $surat = $surat->where('diSetujuiRT', true);
    }

    // Urutkan berdasarkan tanggal
    $surat = $surat->sortByDesc(function ($item) {
        return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item['tanggalPengajuan']);
    })->values();


    /**
     * ===================
     * PAGINATION MANUAL
     * ===================
     */
    $perPage = 5;
    $currentPage = (int) $request->get('page', 1);
    $total = $surat->count();

    $items = $surat->slice(($currentPage - 1) * $perPage, $perPage)->values();

    $paginatedSurat = new LengthAwarePaginator(
        $items,
        $total,
        $perPage,
        $currentPage,
        [
            'path' => url()->current(),
            'query' => $request->query(),
        ]
    );

    return view('rtrw.rt.suratMasuk', [
        'surat' => $paginatedSurat,
        'statusFilter' => $statusFilter
    ]);
}



    public function detailSurat($suratUID)
    {
        $collection = 'surat';
        $surat = $this->firestore->getDocument($collection, $suratUID);

        return view('rtrw.rt.detailSurat', compact('surat'));
    }

    public function accSurat($suratUID)
    {
        // Ambil data surat
        $surat = $this->firestore->getDocument('surat', $suratUID);

        if (!$surat) {
            return back()->withErrors("Surat dengan UID tersebut tidak ditemukan.");
        }

        // Siapkan update dasar
        $updateData = [
            'diSetujuiRT' => true,
        ];

        // Jika RW sudah acc, maka status = selesai
        if (!empty($surat['diSetujuiRW']) && $surat['diSetujuiRW'] === true) {
            $updateData['status'] = 'selesai';
        }

        // Update Firestore
        $update = $this->firestore->addOrUpdateDocument('surat', $suratUID, $updateData);

        if ($update) {
            return back()->with('success', 'Surat berhasil disetujui RT.');
        }

        return back()->withErrors("Gagal mengupdate surat.");
    }

    public function tolakSurat(Request $request, $suratUID)
    {
        $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ]);

        $surat = $this->firestore->getDocument('surat', $suratUID);

        if (!$surat) {
            return back()->withErrors("Surat tidak ditemukan.");
        }

        $update = [
            'alasan_tolak' => $request->alasan_tolak,
            'status' => 'ditolak',
            'diSetujuiRT' => false
        ];

        $this->firestore->addOrUpdateDocument('surat', $suratUID, $update);

        return back()->with('success', 'Surat berhasil ditolak.');
    }


}
