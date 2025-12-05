<?php

namespace App\Http\Controllers\Kelurahan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use Illuminate\Support\Facades\Log;

class KelolaRTRWController extends Controller
{
    protected $firestore;
    protected $realtime;

    public function __construct(FirestoreServices $firestore, RealtimeServices $realtime)
    {
        $this->firestore = $firestore;
        $this->realtime = $realtime;
    }

    /**
     * Tampilkan halaman utama kelola RT/RW
     */
    public function index()
    {
        // Ambil data RT dan RW dari Firestore
        $dataRT = [];
        $dataRW = [];

        try {
            $rtDocs = $this->firestore->getCollectionData('rt');
            $rwDocs = $this->firestore->getCollectionData('rw');

            foreach ($rtDocs as $rt) {
                $nomor = $rt['nomor_rt'] ?? null;
                if ($nomor) {
                    $dataRT[$nomor] = $rt;
                }
            }

            foreach ($rwDocs as $rw) {
                $nomor = $rw['nomor_rw'] ?? null;
                if ($nomor) {
                    $dataRW[$nomor] = $rw;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Gagal memuat data RT/RW: ' . $e->getMessage());
        }

        return view('kelurahan.kelolaRTRW', compact('dataRT', 'dataRW'));
    }

    /**
     * Cari warga berdasarkan nama
     */
    public function cariWarga(Request $request)
    {
        $nama = trim($request->input('nama', ''));

        if (strlen($nama) < 2) {
            return response()->json([]);
        }

        $warga = $this->firestore->getCollectionData('users');

        $hasil = array_filter($warga, function ($item) use ($nama) {
            return isset($item['nama']) && stripos($item['nama'], $nama) !== false;
        });

        return response()->json(array_values($hasil));
    }

    /**
     * Simpan atau update data RT/RW
     */
public function simpanRTRW(Request $request)
{
    $data = $request->validate([
        'uid' => 'required|string',
        'nama' => 'required|string',
        'tipe' => 'required|in:rt,rw',
        'nomor' => 'required|numeric',
        'periode_mulai' => 'required|date',
        'periode_akhir' => 'required|date',
    ]);

    try {
        $tipe = $data['tipe']; // 'rt' atau 'rw'
        $nomor = (int) $data['nomor'];
        $uidBaru = $data['uid'];
        $collection = $tipe;
        $fieldNomor = $tipe === 'rt' ? 'nomor_rt' : 'nomor_rw';
        $docId = str_pad($nomor, 2, '0', STR_PAD_LEFT);

        // Ambil semua data RT & RW aktif
        $rtAktif = $this->firestore->getCollectionData('rt');
        $rwAktif = $this->firestore->getCollectionData('rw');

        // ====== CEK JABATAN GANDA ======
        foreach (array_merge($rtAktif, $rwAktif) as $jabatan) {
            if (
                isset($jabatan['uid']) &&
                $jabatan['uid'] === $uidBaru &&
                now()->between($jabatan['periode_mulai'], $jabatan['periode_akhir'])
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Warga ini sudah menjabat sebagai RT/RW aktif di periode ini.'
                ], 422);
            }
        }

        // ====== CEK SIAPA YANG MENJABAT NOMOR INI ======
        $dokumen = $this->firestore->getDocument($collection, $docId);
        $uidLama = $dokumen['uid'] ?? null;

        // ====== PENGGANTI — SIMPAN RIWAYAT ======
        if ($uidLama && $uidLama !== $uidBaru) {
            $riwayatPayload = [
                'uid' => $uidLama,
                'nama' => $dokumen['nama'] ?? '',
                'tipe' => $tipe,
                $fieldNomor => $nomor,
                'periode_mulai' => $dokumen['periode_mulai'] ?? null,
                'periode_akhir' => now()->toDateString(),
                'digantikan_oleh' => $uidBaru,
                'created_at' => now()->toDateTimeString(),
            ];
            $this->firestore->addDocumentAutoId('riwayat_rtrw', $riwayatPayload);

            // role lama kembali jadi warga
            $this->firestore->addOrUpdateDocument('users', $uidLama, [
                'role' => 'warga'
            ]);
        }

        // ====== PAYLOAD FINAL ======
        $payload = [
            'uid' => $uidBaru,
            'nama' => $data['nama'],
            $fieldNomor => $nomor,
            'periode_mulai' => $data['periode_mulai'],
            'periode_akhir' => $data['periode_akhir'],
            'updated_at' => now()->toDateTimeString(),
        ];

        // ====== SIMPAN FIRESTORE ======
        $this->firestore->addOrUpdateDocument($collection, $docId, $payload);

        // ====== UPDATE ROLE USER BARU ======
        $this->firestore->addOrUpdateDocument('users', $uidBaru, [
            'role' => $tipe
        ]);

        // ============================================================
        // 🔥 SINKRONISASI REALTIME DATABASE
        // ============================================================
        $this->realtime->set("rtrw/{$tipe}/{$docId}", $payload);

        // ============================================================

        return response()->json([
            'success' => true,
            'message' => "Ketua {$tipe} {$nomor} berhasil diperbarui."
        ]);

    } catch (\Throwable $e) {
        Log::error('Error simpanRTRW: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


public function clearRTRW(Request $request)
{
    $data = $request->validate([
        'tipe' => 'required|in:rt,rw',
        'nomor' => 'required|numeric',
    ]);

    try {
        $tipe = $data['tipe']; // rt atau rw
        $nomor = (int) $data['nomor'];
        $collection = $tipe;
        $docId = str_pad($nomor, 2, '0', STR_PAD_LEFT);
        $fieldNomor = $tipe === 'rt' ? 'nomor_rt' : 'nomor_rw';

        // Ambil dokumen Firestore
        $dokumen = $this->firestore->getDocument($collection, $docId);
        if (!$dokumen) {
            return response()->json([
                'success' => false,
                'message' => "Dokumen {$tipe} {$nomor} tidak ditemukan."
            ], 404);
        }

        $uidLama = $dokumen['uid'] ?? null;

        // Jika ada ketua lama → kembalikan role-nya
        if ($uidLama) {
            $this->firestore->addOrUpdateDocument('users', $uidLama, [
                'role' => 'warga',
                'updated_at' => now()->toDateTimeString(),
            ]);
        }

        // Field yang tidak boleh dihapus
        $excludeField = [$fieldNomor];

        // 🔥 Firestore: kosongkan dokumen
        $this->firestore->clearDocumentValues($collection, $docId, $excludeField);

        // 🔥 REALTIME DATABASE: update node rtrw/{tipe}/{docId}
        $this->realtime->set("rtrw/{$tipe}/{$docId}", [
            $fieldNomor => $nomor,
            'uid' => null,
            'nama' => null,
            'periode_mulai' => null,
            'periode_akhir' => null,
            'updated_at' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Data ketua {$tipe} {$nomor} berhasil dikosongkan."
        ]);

    } catch (\Throwable $e) {
        Log::error('Error clearRTRW: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}


}
