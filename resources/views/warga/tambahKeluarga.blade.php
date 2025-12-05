@extends('warga.layouts.layoutsWarga')
@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/tambahKeluarga.css') }}">
@endpush

<div class="form-container" style="padding:20px;">

    <h2>Tambah Anggota Keluarga</h2>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('warga.keluarga.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h3>Data Pribadi</h3>

        <label>NIK:</label>
        <input type="text" name="nik" value="{{ old('nik') }}" required>

        <label>Nama:</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Tempat Lahir:</label>
        <input type="text" name="tempatLahir" value="{{ old('tempatLahir') }}" required>

        <label>Tanggal Lahir:</label>
        <input type="date" name="tanggalLahir" value="{{ old('tanggalLahir') }}" required>

        <label>Jenis Kelamin:</label>
        <select name="jenisKelamin" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Agama:</label>
        <select name="agama" required>
            <option value="">-- Pilih --</option>
            <option>Islam</option>
            <option>Kristen Protestan</option>
            <option>Kristen Katolik</option>
            <option>Buddha</option>
            <option>Hindu</option>
            <option>Konghucu</option>
        </select>

        <label>No. HP:</label>
        <input type="text" name="noHp" value="{{ old('noHp') }}" required>

        <label>Status Perkawinan:</label>
        <select name="statusPerkawinan" required>
            <option value="">-- Pilih --</option>
            <option>Belum</option>
            <option>Sudah</option>
        </select>

        <label>Status dalam Keluarga:</label>
        <select name="statusDiKeluarga" required>
            <option value="">-- Pilih --</option>
            <option>Anak</option>
            <option>Istri</option>
            <option>Famili Lain</option>
        </select>

        <label>Pekerjaan:</label>
        <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" required>



        <label>Alamat (Mengikuti Kepala Keluarga)</label>
        <p>Nama Jalan:  {{ $kepalaKeluarga['namaJalan'] }}</p>
        <p>RT:  {{ $kepalaKeluarga['rt'] }}</p>
        <p>RW:  {{ $kepalaKeluarga['rw'] }}</p>
        <p>Alamat Lengkap:  {{ $kepalaKeluarga['alamat'] }}</p>

        {{-- alamat diisi otomatis dari controller & tidak dapat diubah --}}
        <input type="hidden" name="namaJalan" value="{{ $kepalaKeluarga['namaJalan'] ?? '' }}">
        <input type="hidden" name="provinsi" value="{{ $kepalaKeluarga['provinsi'] ?? 'Jawa Timur' }}">
        <input type="hidden" name="kota" value="{{ $kepalaKeluarga['kota'] ?? '' }}">
        <input type="hidden" name="kecamatan" value="{{ $kepalaKeluarga['kecamatan'] ?? '' }}">
        <input type="hidden" name="kelurahan" value="{{ $kepalaKeluarga['kelurahan'] ?? '' }}">
        <input type="hidden" name="rt" value="{{ $kepalaKeluarga['rt'] ?? '' }}">
        <input type="hidden" name="rw" value="{{ $kepalaKeluarga['rw'] ?? '' }}">

        <label>Dokumen (Opsional)</label>

        <label>Foto KTP atau Dokumen Pendukung Lainnya:</label>
        <input type="file" name="foto_ktp" accept="image/*">


        <br><br>
        <button type="submit" class="btn-primary">Tambah Anggota</button>
    </form>
</div>

@endsection
