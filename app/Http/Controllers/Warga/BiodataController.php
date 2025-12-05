<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use App\Services\SupabaseStorageService;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;


class BiodataController extends Controller
{
    protected $auth;
    protected $firestore;
    protected $realtime;
    protected $supabase;

    public function __construct(FirebaseAuth $auth, FirestoreServices $firestore, RealtimeServices $realtime, SupabaseStorageService $supabase)
    {
        $this->auth = $auth;
        $this->firestore = $firestore;
        $this->realtime = $realtime;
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

        return view('warga.biodataWarga', compact('biodata'));

    }

    public function tampilkanBiodataKeluarga($uid)
    {
        $biodata = $this->realtime->get("penduduks/{$uid}") ?? $this->firestore->getDocument('users', $uid);
        return view('warga.biodataWarga', compact('biodata'));
        
    }

    public function editBiodata($uid)
    {
        $biodata = $this->realtime->get("penduduks/{$uid}") ?? $this->firestore->getDocument('users', $uid);
        // dd($biodata);
        return view('warga.formEditBiodata', compact('biodata'));
    }


    public function submitForm(Request $request, $uid)
    {
        // AMBIL DATA BIODATA BERDASARKAN UID
        $biodata = $this->firestore->getUser($uid) or $this->realtime->get("penduduks/{$uid}");

        if (!$biodata) {
            return redirect()->back()->withErrors('Data biodata tidak ditemukan.');
        }

        // =================== VALIDASI =====================
        $validated = $request->validate([
            'nik' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'agama' => 'required|string|max:50',
            'no_hp' => 'required|string|max:20',
            'status_perkawinan' => 'required|string|max:50',
            'status_dalam_keluarga' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'nama_jalan' => 'required|string|max:150',
            'provinsi' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'rt' => 'required|integer|max:37',
            'rw' => 'required|integer|max:10',
            'foto_ktp' => 'file|mimes:jpg,jpeg,png|max:2048',
            'foto_kk' => 'file|mimes:jpg,jpeg,png|max:2048',
        ]);
        


        // UPLOAD FOTO KTP
        if ($request->hasFile('foto_ktp')) {
            // Pastikan folder ada
            Storage::disk('local')->makeDirectory('temp');

            // Simpan file
            $tempPath = Storage::disk('local')->putFile('temp', $request->file('foto_ktp'));

            // Absolute path
            $fullPath = Storage::disk('local')->path($tempPath);
            \Log::info("CEK FILE: " . $fullPath . ' exists? ' . (file_exists($fullPath) ? 'YES' : 'NO'));

            // Nama file di Supabase
            $fileName = 'ktp/' . uniqid() . '.' . $request->file('foto_ktp')->getClientOriginalExtension();


            // Upload
            $validated['foto_ktp_url'] = $this->supabase->upload($fullPath, $fileName);

            // Hapus setelah upload
            Storage::disk('local')->delete($tempPath);
        }


        // UPLOAD FOTO KK
        if ($request->hasFile('foto_kk')) {
            // Pastikan folder ada
            Storage::disk('local')->makeDirectory('temp');

            // Simpan file
            $tempPath = Storage::disk('local')->putFile('temp', $request->file('foto_kk'));

            // Absolute path
            $fullPath = Storage::disk('local')->path($tempPath);
            \Log::info("CEK FILE: " . $fullPath . ' exists? ' . (file_exists($fullPath) ? 'YES' : 'NO'));

            // Nama file di Supabase
            $fileName = 'kk/' . uniqid() . '.' . $request->file('foto_ktp')->getClientOriginalExtension();


            // Upload
            $validated['foto_kk_url'] = $this->supabase->upload($fullPath, $fileName);

            // Hapus setelah upload
            Storage::disk('local')->delete($tempPath);
        }

        // FORMAT HP
        if (!str_starts_with($validated['no_hp'], '+62')) {
            $validated['no_hp'] = '+62' . ltrim($validated['no_hp'], '0');
        }

        // SUSUN ALAMAT
        $alamat = $validated['nama_jalan'] . ', RT ' . $validated['rt'] .
            ', RW ' . $validated['rw'] .
            ', Kel. ' . $validated['kelurahan'] .
            ', Kec. ' . $validated['kecamatan'] .
            ', ' . $validated['kota'] .
            ', ' . $validated['provinsi'];

        // --------------------------
        // DATA YANG DISIMPAN
        // --------------------------
        $userData = [
            'uid' => $uid,                         // <-- pakai UID dari parameter, bukan session
            'nik' => $validated['nik'],
            'nama' => $validated['nama'],
            'tempatLahir' => $validated['tempat_lahir'],
            'tanggalLahir' => $validated['tanggal_lahir'],
            'jenisKelamin' => $validated['jenis_kelamin'],
            'kewarganegaraan' =>'NKRI',
            'agama' => $validated['agama'],
            'noHp' => $validated['no_hp'],
            'email' => $biodata['email'] ?? '-',
            'statusPerkawinan' => $validated['status_perkawinan'],
            'statusDiKeluarga' => $validated['status_dalam_keluarga'],
            'pekerjaan' => $validated['pekerjaan'],
            'alamat' => $alamat,
            'namaJalan' => $validated['nama_jalan'],
            'provinsi' => $validated['provinsi'],
            'kota' => $validated['kota'],
            'kecamatan' => $validated['kecamatan'],
            'kelurahan' => $validated['kelurahan'],
            'rt' => $validated['rt'],
            'rw' => $validated['rw'],
            'urlFotoKtp' => $validated['foto_ktp_url'] ?? ($biodata['urlFotoKtp'] ?? null),
            'urlFotoKk'  => $validated['foto_kk_url'] ?? ($biodata['urlFotoKk'] ?? null),
            'updatedAt' => now()->toDateTimeString(),
        ];

        // SIMPAN
        $this->firestore->addOrUpdateDocument("users", $uid, $userData);
        $this->realtime->update("penduduks/{$uid}", $userData);

        return redirect()->back()->with('success', 'Biodata Berhasil diperbarui');
    }

}
