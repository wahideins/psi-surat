<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }

        .halaman {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            box-sizing: border-box;
        }

        .text-center { text-align: center; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12pt;
        }

        .data-table td {
            padding: 3px 0;
        }

        .label {
            width: 170px;
        }

        .mt-20 { margin-top: 20px; }
        .mt-40 { margin-top: 40px; }

        .ttd-wrapper {
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            width: 100%;
            text-align: right;
        }

        .space-ttd {
            height: 60px;
        }
    </style>

</head>
<body>

<div class="halaman">

    <!-- HEADER -->
    <div class="text-center">
        <b>RUKUN TETANGGA {{ $biodata['rt'] }} <br>
        KELURAHAN SUKORAME KECAMATAN MOJOROTO <br>
        KOTA KEDIRI</b>
    </div>

    <hr style="margin: 8px 0 20px 0;">

    <!-- JUDUL -->
    <h3 class="text-center" style="margin-top: 10px;">
        <u>SURAT PENGANTAR</u><br>
    </h3>

    <!-- PEMBUKA -->
    <p>
        Saya yang bertanda tangan dibawah ini:
    </p>

    <!-- DATA DIRI -->
    <table class="data-table">
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>: {{ $biodata['nama'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>: {{ $biodata['jenisKelamin'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tempat / Tanggal Lahir</td>
            <td>: {{ $biodata['tempatLahir'] ?? '-' }}, {{ $biodata['tanggalLahir'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. KTP / KK</td>
            <td>: {{ $biodata['nik'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kewarganegaraan</td>
            <td>: WNI</td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>: {{ $biodata['agama'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $biodata['alamat'] ?? '-' }}</td>
        </tr>
    </table>

    <!-- ISI SURAT -->
    <p class="mt-20" style="text-align: justify;">
        Merupakan warga di wilayah RT {{ $biodata['rt'] }}
        Kelurahan Sukorame. Surat pengantar ini dibuat untuk keperluan
        <b>{{ $data['kategori'] ?? 'kelengkapan administrasi' }}</b>.
    </p>

    <p style="margin-top: 15px;">
        Demikian surat pengantar ini dibuat agar dapat dipergunakan sebagaimana mestinya.
    </p>

    <!-- TANDA TANGAN -->
    <div class="ttd-wrapper mt-40">
        <div class="ttd-box">
            <p>Kediri, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Pemohon, </p>
            <div class="space-ttd"></div>
            <p><b><u>{{ $biodata['nama'] ?? '................................' }}</u></b></p>
        </div>
    </div>

</div>

</body>
</html>
