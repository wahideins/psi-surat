@extends('warga.layouts.layoutsWarga')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/ajukanSurat.css') }}">
@endpush
@section('content')
    <div class="header">
        <h2>Ajukan Surat Pengantar</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="header">
        <h3>Pemohon</h3>
        <p>Pilih pemohon untuk surat yang akan dibuat/diajukan:</p>
    </div>

    <form id="formSurat" method="POST" action="{{ route('warga.ajukanSurat.submit') }}">
        @csrf
        <div class="form-group">
            <input type="hidden" name="pengajuData" id="pengajuData">

            <select id="gantiData" class="form-control">
                <option value="{{ json_encode($biodata) }}">(Kepala Keluarga) {{ $biodata['nama'] }}</option>

                @foreach($anggota as $a)
                    <option value="{{ json_encode($a) }}">
                        {{ $a['nama'] }} - {{ $a['nik'] }}
                    </option>
                @endforeach
            </select>


            <label for="kategori">Maksud/Tujuan</label>
            <select name="kategori" id="kategori" class="form-control" required>
                <option value="">-- Pilih Maksud/Tujuan --</option>
                <option value="Surat Keterangan Miskin">Surat Keterangan Miskin</option>
                <option value="Rekomendasi Perkawinan">Rekomendasi Perkawinan</option>
                <option value="Legalisasi Pendaftaran TNI PORLI">Legalisasi Pendaftaran TNI PORLI</option>
                <option value="Legalisasi Pernyataan Waris">Legalisasi Pernyataan Waris</option>
                <option value="Legalisasi Persyaratan Pensiun">Legalisasi Persyaratan Pensiun</option>
                <option value="Legalisasi Pengajuan Cerai PNS">Legalisasi Pengajuan Cerai PNS</option>
                <option value="Surat Keterangan Belum Menikah">Surat Keterangan Belum Menikah</option>
                <option value="Rekomendasi Izin Keramaian">Rekomendasi Izin Keramaian</option>
                <option value="Surat Keterangan Bepergian (BORO)">Surat Keterangan Bepergian (BORO)</option>
                <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                <option value="Surat Keterangan Kematian dan Kutipan Kematian">Surat Keterangan Kematian dan Kutipan Kematian</option>
                <option value="Surat Keterangan Penghasilan">Surat Keterangan Penghasilan</option>
                <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
                <option value="Legalisasi Surat Kuasa">Legalisasi Surat Kuasa</option>
                <option value="Keterangan Umum">Keterangan Umum</option>
                <option value="Lain-Lain">Lain-Lain</option>
            </select>
        </div>

        <div class="form-group">
            <label for="keperluan">Keterangan</label>
            <textarea type="text" name="keperluan" id="keperluan" class="form-control" placeholder="(Opsional) Jelaskan Maksud/Tujuan Anda Mengirim Surat Ini"></textarea>
        </div>

        <button id="btnAjukanSurat" type="submit" class="btn btn-primary">Ajukan Permintaan</button>

    </form>

<script>
document.getElementById('gantiData')?.addEventListener('change', function() {
    let data = this.value;
    if(!data) return;

    let b = JSON.parse(data);

    // Isi hidden input
    document.getElementById('pengajuData').value = this.value;

    // Ubah tampilan biodata
    document.getElementById('b_nik').textContent = b.nik ?? '-';
    document.getElementById('b_nama').textContent = b.nama ?? '-';
    document.getElementById('b_ttl').textContent = (b.tempatLahir ?? '-') + ', ' + (b.tanggalLahir ?? '-');
    document.getElementById('b_jk').textContent = b.jenisKelamin ?? '-';
    document.getElementById('b_alamat').textContent = b.alamat ?? '-';
    document.getElementById('b_rtrw').textContent = (b.rt ?? '-') + '/' + (b.rw ?? '-');
    document.getElementById('b_kecamatan').textContent = b.kecamatan ?? '-';
    document.getElementById('b_agama').textContent = b.agama ?? '-';
    document.getElementById('b_status').textContent = b.statusPerkawinan ?? '-';
    document.getElementById('b_kerja').textContent = b.pekerjaan ?? '-';
    document.getElementById('b_negara').textContent = b.kewarganegaraan ?? '-';
});
</script>

@endsection
