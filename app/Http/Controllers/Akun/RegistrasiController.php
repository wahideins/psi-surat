<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use App\Services\SupabaseStorageService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class RegistrasiController extends Controller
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

    public function tampilkanForm()
    {
        return view('auth.register');
    }

    public function submitForm(Request $request)
    {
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
            'email' => 'required|email',
            'password' => 'required|min:6',
            'foto_ktp' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'foto_kk' => 'required|file|mimes:jpg,jpeg,png|max:2048',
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


        // Format nomor HP
        if (!str_starts_with($validated['no_hp'], '+62')) {
            $validated['no_hp'] = '+62' . ltrim($validated['no_hp'], '0');
        }

        // Buat user di Firebase Auth
        try {
            // Coba buat user di Firebase Auth
            $firebaseUser = $this->auth->createUser([
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
        } catch (\Kreait\Firebase\Exception\Auth\EmailExists $e) {
            return back()
                ->withErrors(['email' => 'Email sudah terdaftar. Silakan gunakan email lain.'])
                ->withInput();
        } catch (\Kreait\Firebase\Exception\AuthException $e) {
            return back()
                ->withErrors(['firebase' => 'Gagal membuat akun Firebase: ' . $e->getMessage()])
                ->withInput();
        } catch (\Exception $e) {
            // Tangani error tak terduga supaya tidak keluar halaman error Laravel
            return back()
                ->withErrors(['general' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }


        // Buat link verifikasi email
        $verifyLink = $this->auth->getEmailVerificationLink($validated['email']);

        // Kirim email verifikasi menggunakan Laravel Mail (opsional)
        try {
            Mail::raw("Silakan verifikasi akun Anda melalui tautan berikut:\n\n$verifyLink", function ($message) use ($validated) {
                $message->to($validated['email'])
                        ->subject('Verifikasi Akun Anda');
            });
        } catch (\Exception $e) {
            // Jangan hentikan proses jika email gagal
            \Log::warning('Gagal mengirim email verifikasi: '.$e->getMessage());
        }

        $alamat = $validated['nama_jalan'] . ', RT ' . $validated['rt'] .
                ', RW ' . $validated['rw'] .
                ', Kel. ' . $validated['kelurahan'] .
                ', Kec. ' . $validated['kecamatan'] .
                ', ' . $validated['kota'] .
                ', ' . $validated['provinsi'];


        // Simpan ke Firestore
        $userData = [
            'nik' => $validated['nik'],
            'nama' => $validated['nama'],
            'tempatLahir' => $validated['tempat_lahir'],
            'tanggalLahir' => $validated['tanggal_lahir'],
            'jenisKelamin' => $validated['jenis_kelamin'],
            'kewarganegaraan'=>'NKRI',
            'agama' => $validated['agama'],
            'noHp' => $validated['no_hp'],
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
            'email' => $validated['email'],
            'urlFotoKtp' => $validated['foto_ktp_url'],
            'urlFotoKk'  => $validated['foto_kk_url'], 
            'uid' => $firebaseUser->uid,
            'role' => 'warga',
            'createdAt' => now()->toDateTimeString(),
        ];

        $this->firestore->addUser($userData);
        $this->realtime->set("penduduks/{$userData['uid']}", $userData);

        return redirect()->back()->with('success', 'Pendaftaran berhasil! Cek email Anda untuk verifikasi.');
    }
}
