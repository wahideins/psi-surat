<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class KeluargaController extends Controller
{
    protected $firestore;
    protected $realtime;

    public function __construct(FirestoreServices $firestore, RealtimeServices $realtime)
    {
        $this->firestore = $firestore;
        $this->realtime = $realtime;
    }

    public function anggotaKeluarga()
    {
        $session = session('user');
        $uid = $session->uid;

        // Ambil anggota berdasarkan kepala keluarga
        $anggota = $this->firestore->getByField('users', 'kepalaKeluargaUid', $uid);

        return view('warga.anggotaKeluarga', compact('anggota'));
    }

    public function tambahKeluarga()
    {
        $session = Session::get('user');

        if (!$session || empty($session->uid)) {
            return redirect()->route('login')->withErrors('Sesi pengguna tidak ditemukan.');
        }

        $uid = $session->uid;
        $kepalaKeluarga = $this->firestore->getUser($uid);

        if (($kepalaKeluarga['statusDiKeluarga'] ?? null) !== "Kepala Keluarga") {
            return redirect()->back()->withErrors('Hanya kepala keluarga yang dapat menambah anggota keluarga.');
        }

        return view('warga.tambahKeluarga', compact('kepalaKeluarga'));
    }

    public function submitKeluarga(Request $request)
    {
        try {
            Log::info("[KELUARGA] Submit keluarga dimulai", [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            $session = Session::get('user');

            if (!$session || empty($session->uid)) {
                Log::warning("[KELUARGA] Session tidak valid saat submit keluarga");
                return redirect()->route('login')->withErrors('Sesi tidak ditemukan.');
            }

            $uid = $session->uid;
            Log::info("[KELUARGA] UID pengguna", ['uid' => $uid]);

            $kepala = $this->firestore->getUser($uid);

            if (!$kepala) {
                Log::error("[KELUARGA] Data kepala keluarga tidak ditemukan di Firestore", ['uid' => $uid]);
                return redirect()->back()->withErrors('Data kepala keluarga tidak ditemukan.');
            }

            if (($kepala['statusDiKeluarga'] ?? null) !== "Kepala Keluarga") {
                Log::warning("[KELUARGA] Akses ditolak, user bukan kepala keluarga", ['uid' => $uid, 'status' => $kepala['statusDiKeluarga'] ?? null]);
                return redirect()->back()->withErrors('Anda bukan kepala keluarga.');
            }

            $validated = $request->validate([
                'nik' => 'required',
                'nama' => 'required',
                'tempatLahir' => 'required',
                'tanggalLahir' => 'required|date',
                'jenisKelamin' => 'required',
                'agama' => 'required',
                'noHp' => 'required',
                'statusPerkawinan' => 'required',
                'statusDiKeluarga' => 'required|not_in:Kepala Keluarga', 
                'pekerjaan' => 'required',
            ]);

            Log::info("[KELUARGA] Validasi berhasil", $validated);

            // Generate UID baru
            $uidBaru = Str::random(16);
            Log::info("[KELUARGA] UID anggota baru dibuat", ['uidBaru' => $uidBaru]);

            // Copy alamat dari kepala keluarga
            $alamat = $kepala['namaJalan'] . ', RT ' . $kepala['rt'] .
                ', RW ' . $kepala['rw'] .
                ', Kel. ' . $kepala['kelurahan'] .
                ', Kec. ' . $kepala['kecamatan'] .
                ', ' . $kepala['kota'] .
                ', ' . $kepala['provinsi'];

            $dataKeluarga = array_merge($validated, [
                'uid' => $uidBaru,
                'kepalaKeluargaUid' => $uid,
                'alamat' => $alamat,
                'namaJalan'=> $kepala['namaJalan'],
                'rt'=> $kepala['rt'],
                'rw'=> $kepala['rw'],
                'kelurahan'=> $kepala['kelurahan'],
                'kecamatan'=> $kepala['kecamatan'],
                'kota'=> $kepala['kota'],
                'role' => 'warga',
                'provinsi'=> $kepala['provinsi'],
                'urlFotoKk' => $kepala['urlFotoKk'] ?? null,
                'urlFotoKtp' => $kepala['urlFotoKtp'] ?? null,
            ]);

            Log::info("[KELUARGA] Data final anggota keluarga", $dataKeluarga);

            // Simpan ke Firestore
            $this->firestore->addOrUpdateDocument('users', $uidBaru, $dataKeluarga);
            Log::info("[KELUARGA] Disimpan ke Firestore", ['uid' => $uidBaru]);

            // Simpan ke Realtime DB
            $this->realtime->set("penduduks/{$uidBaru}", $dataKeluarga);
            Log::info("[KELUARGA] Disimpan ke Realtime Database", ['uid' => $uidBaru]);

            return redirect()->back()->with('success', 'Anggota keluarga berhasil ditambahkan.');

        } catch (\Throwable $e) {
            Log::error("[KELUARGA] Error saat menambah anggota keluarga", [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return redirect()->back()->withErrors('Terjadi kesalahan saat menambahkan anggota keluarga.');
        }
    }

    public function deleteKeluarga($uid, $nik)
    {
        $this->firestore->deleteDocument('users', $uid);
        $this->realtime->delete("penduduks/{$nik}");

        return back()->with('success', 'Anggota keluarga berhasil dihapus.');
    }

}
