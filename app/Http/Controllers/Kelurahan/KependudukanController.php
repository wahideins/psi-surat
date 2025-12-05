<?php

namespace App\Http\Controllers\Kelurahan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirestoreServices;
use App\Services\RealtimeServices;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class KependudukanController extends Controller
{

    protected $auth;
    protected $firestore;
    protected $realtime;

    public function __construct(FirebaseAuth $auth, FirestoreServices $firestore, RealtimeServices $realtime    )
    {
        $this->auth = $auth;
        $this->firestore = $firestore;
    }

    public function getWarga()
    {
        // Ambil semua user dari Firestore
        $warga = $this->firestore->getCollectionData('users') ?? $this->realtime->get('penduduks.json');

        // dd($warga);

        // Kirim ke view Blade
        return view('kelurahan.daftarWarga', compact('warga'));
    }

    public function detailWarga($uid)
    {
        $warga = $this->firestore->getUser($uid);

        return view('kelurahan.detailWarga',compact('warga'));
    }

    public function getKepalaKeluarga()
    {
        $kepalaKeluarga = $this->firestore->getUsersByField('statusDiKeluarga', 'Kepala Keluarga');
        
        return view('kelurahan.kepalaKeluarga', compact('kepalaKeluarga'));

    }

    public function getJabatan($field, $value)
    {
        $warga = $this->firestore->getUsersByField($field, $value);
        return view('kelurahan.wargaWithJabatan', compact('warga'));
    }

    public function halamanRT()
    {
        $rtAktif = $this->firestore->getCollectionData('rt');

        $rtAktif = collect($rtAktif)
                    ->sortBy(function ($item) {
                        // Pastikan bisa diurutkan secara numerik (bukan string)
                        return (int) ($item['nomor_rt'] ?? 0);
                    })
                    ->values()
                    ->all();
        // dd($rtAktif);
        return view('kelurahan.rt', [
            'rtAktif' => $rtAktif
        ]);
    }


    public function halamanRW()
    {
        $rwAktif = $this->firestore->getCollectionData('rw');

        $rwAktif = collect($rwAktif)
                    ->sortBy(function ($item) {
                        // Pastikan bisa diurutkan secara numerik (bukan string)
                        return (int) ($item['nomor_rw'] ?? 0);
                    })
                    ->values()
                    ->all();

        return view('kelurahan.rw', [
            'rwAktif' => $rwAktif
        ]);
    }



}
