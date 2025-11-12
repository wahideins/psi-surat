<?php

namespace App\Http\Controllers\Kelurahan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use Illuminate\Support\Facades\Log;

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
}
