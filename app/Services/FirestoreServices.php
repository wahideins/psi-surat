<?php

namespace App\Services;

use Google\Cloud\Firestore\FirestoreClient;
use Google\Cloud\Core\Exception\GoogleException;

class FirestoreServices
{
    protected FirestoreClient $firestore;

    public function __construct(FirestoreClient $firestore)
    {
        $this->firestore = $firestore;
    }

    /**
     * Ambil referensi ke koleksi tertentu
     */
    public function collection(string $name)
    {
        return $this->firestore->collection($name);
    }

    /**
     * Ambil semua data dari koleksi
     */
    public function getCollectionData(string $collection): array
    {
        $documents = $this->firestore->collection($collection)->documents();

        $data = [];
        foreach ($documents as $document) {
            if ($document->exists()) {
                $item = $document->data();
                $item['id'] = $document->id(); // simpan id dokumen juga
                $data[] = $item;
            }
        }

        return $data;
    }

    /**
     * Tambah atau update dokumen berdasarkan UID
     */
        public function addOrUpdateDocument(string $collection, string $uid, array $data): bool
        {
            try {
                $this->firestore
                    ->collection($collection)
                    ->document($uid)
                    ->set($data, ['merge' => true]);
                return true;
            } catch (GoogleException $e) {
                \Log::error('Firestore addOrUpdateDocument error: ' . $e->getMessage());
                return false;
            }
        }


    /**
     * Tambah dokumen baru dengan ID otomatis
     */
    public function addDocumentAutoId(string $collection, array $data): ?string
    {
        try {
            $ref = $this->firestore->collection($collection)->add($data);
            return $ref->id();
        } catch (GoogleException $e) {
            \Log::error('Firestore addDocumentAutoId error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ambil satu dokumen berdasarkan ID
     */
    public function getDocument(string $collection, string $id): ?array
    {
        $snapshot = $this->firestore->collection($collection)->document($id)->snapshot();

        if ($snapshot->exists()) {
            $data = $snapshot->data();
            $data['id'] = $snapshot->id();
            return $data;
        }

        return null;
    }

    /**
     * Hapus dokumen berdasarkan ID
     */
    public function deleteDocument(string $collection, string $id): bool
    {
        try {
            $this->firestore->collection($collection)->document($id)->delete();
            return true;
        } catch (GoogleException $e) {
            \Log::error('Firestore deleteDocument error: ' . $e->getMessage());
            return false;
        }
    }

/**
 * Kosongkan semua nilai field dalam dokumen tanpa menghapus field tertentu
 */
public function clearDocumentValues(string $collection, string $documentId, array $excludeFields = []): bool
{
    try {
        $document = $this->firestore->collection($collection)->document($documentId)->snapshot();

        if (!$document->exists()) {
            return false;
        }

        $data = $document->data();

        // Kosongkan semua field kecuali yang dikecualikan
        $cleared = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $excludeFields, true)) {
                $cleared[$key] = $value; // biarkan tetap
            } else {
                $cleared[$key] = null;   // kosongkan nilainya
            }
        }

        // Simpan perubahan
        $this->firestore
            ->collection($collection)
            ->document($documentId)
            ->set($cleared, ['merge' => true]);

        return true;
    } catch (GoogleException $e) {
        \Log::error('Firestore clearDocumentValues error: ' . $e->getMessage());
        return false;
    }
}

    public function getByField(string $collection, string $field, $value): array
    {
        $query = $this->firestore
            ->collection($collection)
            ->where($field, '=', $value)
            ->documents();

        $data = [];

        foreach ($query as $document) {
            if ($document->exists()) {
                $item = $document->data();
                $item['id'] = $document->id();
                $data[] = $item;
            }
        }

        return $data;
    }


    public function addUser(array $data)
    {
        return $this->firestore
            ->collection('users')
            ->document($data['uid'])
            ->set($data);
    } //MENAMBAHKAN USER

    public function getUser($uid)
    {
        return $this->firestore
            ->collection('users')
            ->document($uid)
            ->snapshot()
            ->data(); 
    } //MENGAMBIL DATA USER YANG SEDANG LOGIN

    public function getAllUsers()
    {
        $documents = $this->firestore
            ->collection('users')
            ->documents();
    
        $data = [];
        foreach ($documents as $document) {
            if ($document->exists()) {
                $item = $document->data();
                $item['id'] = $document->id(); // simpan id dokumen juga
                $data[] = $item;
            }
        }

        return $data;
    } //MENGAMBIL SEMUA USERS (DALAM HAL INI SEMUA JABATAN DIAMBIL)


    public function getUsersByField($field, $value)
    {
        $documents = $this->firestore
            ->collection('users')
            ->documents();

        $data = [];
        foreach ($documents as $document) {
            if ($document->exists()) {
                $item = $document->data();
                $item['id'] = $document->id();

                if (isset($item[$field]) && $item[$field] === $value) {
                    $data[] = $item;
                }
            }
        }

        return $data;
    }


    public function addSurat(array $data)
    {
        return $this->firestore
            ->collection('surat')
            ->document($data['suratUID'])
            ->set($data);
    }

    public function getSurat($uid)
    {
        $documents = $this->firestore
            ->collection('surat')
            ->where('pembuatId', '=', $uid)
            ->documents();

        $result = [];
        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $result[$doc->id()] = $doc->data();
            }
        }

        return $result;
    }
    
    public function cekRTRWExist($tipe, $nomor, $periodeMulai, $periodeAkhir)
    {
        $collection = $this->firestore->collection($tipe)->documents();

        foreach ($collection as $doc) {
            if (!$doc->exists()) continue;

            $data = $doc->data();
            $mulai = $data['periode_mulai'] ?? null;
            $akhir = $data['periode_akhir'] ?? null;

            if (
                isset($data['nomor_' . $tipe]) &&
                $data['nomor_' . $tipe] == $nomor &&
                $mulai <= $periodeAkhir &&
                $akhir >= $periodeMulai
            ) {
                return [
                    'exists' => true,
                    'doc_id' => $doc->id(),
                    'data' => $data
                ];
            }
        }

        return ['exists' => false];
    }

    public function simpanRt(array $data)
    {
        return $this->firestore->collection('rt')->add($data);
    }

    public function simpanRw(array $data)
    {
        return $this->firestore->collection('rw')->add($data);
    }

    public function hapusRTRW($tipe, $docId)
    {
        return $this->firestore->collection($tipe)->document($docId)->delete();
    }

    public function tambahRiwayatRTRW(array $data)
    {
        $id = uniqid('riwayat_');
        return $this->firestore->collection('riwayatRTRW')->document($id)->set($data);
    }


}
