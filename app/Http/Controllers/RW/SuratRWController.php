<?php

namespace App\Http\Controllers\RW;

use App\Http\Controllers\Controller;
use App\Services\FirestoreServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SuratRWController extends Controller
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
    $nomorRW = $biodata['rw'];

    // Ambil filter
    $statusFilter = $request->get('status', 'all');

    // Ambil semua surat milik RT tertentu, selain draft
    $surat = collect($this->firestore->getByField('surat', 'dataPemohon.rw', $nomorRW))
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

    if ($statusFilter == 'selesai') {
        $surat = $surat->where('diSetujuiRW', true);
    }

    // Urutkan berdasarkan tanggal
    $surat = $surat->sortByDesc(function ($item) {
        return \Carbon\Carbon::parse($item['tanggalPengajuan']);
    });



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

    return view('rtrw.rw.suratMasuk', [
        'surat' => $paginatedSurat,
        'statusFilter' => $statusFilter
    ]);
}



    public function detailSurat($suratUID)
    {
        $collection = 'surat';
        $surat = $this->firestore->getDocument($collection, $suratUID);

        return view('rtrw.rw.detailSurat', compact('surat'));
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
            'diSetujuiRW' => true,
        ];

        // Jika RW sudah acc, maka status = selesai
        if (!empty($surat['diSetujuiRT']) && $surat['diSetujuiRT'] === true) {
            $updateData['status'] = 'selesai';
        }

        // Update Firestore
        $update = $this->firestore->addOrUpdateDocument('surat', $suratUID, $updateData);

        if ($update) {
            return back()->with('success', 'Surat berhasil disetujui RW.');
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
            'diSetujuiRW' => false
        ];

        $this->firestore->addOrUpdateDocument('surat', $suratUID, $update);

        return back()->with('success', 'Surat berhasil ditolak.');
    }


}
