@extends('warga.layouts.layoutsWarga')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/warga/editBiodata.css') }}">

    <style>
        .alert-danger {
            background-color: #ffe4e4;
            border: 1px solid #ff4d4d;
            color: #a60000;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .alert-success {
            background-color: #e8ffea;
            border: 1px solid #32cd32;
            color: #2d7a2d;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .error {
            color: #d00;
            font-size: 0.9em;
            margin-top: 4px;
            display: block;
        }

        form {
            max-width: 800px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display:block;
            margin-top:15px;
        }

        input, select {
            width:100%;
            padding:8px;
            margin-top:5px;
        }

        .radio-group {
            display:flex;
            gap:30px;
            margin-top:5px;
        }

        button {
            margin-top:20px;
            padding:10px 25px;
            cursor:pointer;
        }

        .nav-buttons {
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

    </style>
@endpush

@section('content')
<h2>Edit Biodata Warga</h2>

{{-- SUCCESS MESSAGE --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ERROR MESSAGE --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('warga.updatedBiodata', ['uid' => $biodata['uid']]) }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- ========================== BIODATA ========================== --}}

    <label>NIK:</label>
    <input type="text" name="nik" value="{{ $biodata['nik'] ?? '' }}" required>
    @error('nik') <span class="error">{{ $message }}</span> @enderror

    <label>Nama:</label>
    <input type="text" name="nama" value="{{ $biodata['nama'] ?? '' }}" required>
    @error('nama') <span class="error">{{ $message }}</span> @enderror

    <label>Tempat Lahir:</label>
    <input type="text" name="tempat_lahir" value="{{ $biodata['tempatLahir'] ?? '' }}" required>
    @error('tempat_lahir') <span class="error">{{ $message }}</span> @enderror

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir" value="{{ $biodata['tanggalLahir'] ?? '' }}" required>
    @error('tanggal_lahir') <span class="error">{{ $message }}</span> @enderror

    <label>Jenis Kelamin:</label>
    <div class="radio-group">
        <label><input type="radio" name="jenis_kelamin" value="Laki-laki"
            {{ ($biodata['jenisKelamin'] ?? '') == 'Laki-laki' ? 'checked' : '' }}>
            Laki-laki
        </label>

        <label><input type="radio" name="jenis_kelamin" value="Perempuan"
            {{ ($biodata['jenisKelamin'] ?? '') == 'Perempuan' ? 'checked' : '' }}>
            Perempuan
        </label>
    </div>
    @error('jenis_kelamin') <span class="error">{{ $message }}</span> @enderror


    <label>Agama:</label>
    <select name="agama" required>
        <option value="">-- Pilih Agama --</option>
        @php
            $agamaList = ['Islam', 'Kristen Protestan','Kristen Katolik','Buddha','Hindu','Konghucu'];
        @endphp

        @foreach ($agamaList as $agama)
            <option value="{{ $agama }}"
                {{ ($biodata['agama'] ?? '') == $agama ? 'selected' : '' }}>
                {{ $agama }}
            </option>
        @endforeach
    </select>
    @error('agama') <span class="error">{{ $message }}</span> @enderror

    <label>No. HP:</label>
    <input type="text" name="no_hp" value="{{ $biodata['noHp'] ?? '' }}" placeholder="8123456789" required>
    @error('no_hp') <span class="error">{{ $message }}</span> @enderror



    {{-- ========================== STATUS ========================== --}}

    <label>Status Perkawinan:</label>
    <div class="radio-group">
        <label><input type="radio" name="status_perkawinan" value="Belum"
            {{ ($biodata['statusPerkawinan'] ?? '') == 'Belum' ? 'checked' : '' }}>
            Belum
        </label>

        <label><input type="radio" name="status_perkawinan" value="Sudah"
            {{ ($biodata['statusPerkawinan'] ?? '') == 'Sudah' ? 'checked' : '' }}>
            Sudah
        </label>
    </div>
    @error('status_perkawinan') <span class="error">{{ $message }}</span> @enderror

    <label>Status Dalam Keluarga:</label>
    <select name="status_dalam_keluarga" required>
        <option value="">-- Pilih --</option>

        @php
            $statusKeluarga = ['Kepala Keluarga','Anak','Istri','Famili Lain'];
        @endphp

        @foreach ($statusKeluarga as $status)
            <option value="{{ $status }}"
                {{ ($biodata['statusDiKeluarga'] ?? '') == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status_dalam_keluarga') <span class="error">{{ $message }}</span> @enderror

    <label>Pekerjaan:</label>
    <input type="text" name="pekerjaan" value="{{ $biodata['pekerjaan'] ?? '' }}" required>
    @error('pekerjaan') <span class="error">{{ $message }}</span> @enderror



    {{-- ========================== ALAMAT ========================== --}}

    <label>Nama Jalan:</label>
    <input type="text" name="nama_jalan" value="{{ $biodata['namaJalan'] ?? '' }}" required>
    @error('nama_jalan') <span class="error">{{ $message }}</span> @enderror

        <label>Provinsi:</label>
        <input type="text" name="provinsi" value="Jawa Timur" readonly>

        <label>Kota/Kab:</label>
        <select name="kota" id="kota" required>
            <option value="Kediri"> Kediri </option>
        </select>
        @error('kota') <span class="error">{{ $message }}</span> @enderror

        <label>Kecamatan:</label>
        <select name="kecamatan" id="kecamatan" required>
            <option value="Mojoroto">Mojoroto</option>
        </select>
        @error('kecamatan') <span class="error">{{ $message }}</span> @enderror

        <label>Kel/Desa:</label>
        <select name="kelurahan" id="kelurahan" required>
            <option value="Sukorame">Sukorame</option>
        </select>
        @error('kelurahan') <span class="error">{{ $message }}</span> @enderror

    <label>RT:</label>
    <input type="number" name="rt" value="{{ $biodata['rt'] ?? '' }}" max="37" required>
    @error('rt') <span class="error">{{ $message }}</span> @enderror

    <label>RW:</label>
    <input type="number" name="rw" value="{{ $biodata['rw'] ?? '' }}" max="10" required>
    @error('rw') <span class="error">{{ $message }}</span> @enderror



{{-- ========================== FOTO ========================== --}}

<label>Foto KTP (upload ulang jika ingin ganti):</label>
@if(!empty($biodata['urlFotoKtp']))
    <img src="{{ $biodata['urlFotoKtp'] }}" alt="KTP" style="max-width:200px;margin-top:5px;">
@endif
<input type="file" name="foto_ktp" accept="image/*">
@error('foto_ktp') <span class="error">{{ $message }}</span> @enderror


<label>Foto KK (upload ulang jika ingin ganti):</label>
@if(!empty($biodata['urlFotoKk']))
    <img src="{{ $biodata['urlFotoKk'] }}" alt="KK" style="max-width:200px;margin-top:5px;">
@endif
<input type="file" name="foto_kk" accept="image/*">
@error('foto_kk') <span class="error">{{ $message }}</span> @enderror




    {{-- ========================== BUTTON ========================== --}}

    <div class="nav-buttons">
        <a href="{{ route('biodataWarga') }}">Kembali</a>
        <button type="submit">Simpan Perubahan</button>
    </div>

</form>

@endsection