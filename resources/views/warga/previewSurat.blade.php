<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar RT/RW</title>

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        margin: 0;
        padding: 0;
        font-size: 3.5mm;
    }

    .halaman {
        width: 210mm;
        min-height: 297mm;
        padding: 15mm;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    .content {
        flex: 1; 
        display: flex;
        flex-direction: column;
    }

    .row {
        display: flex;
        flex-direction: row;
        width: 100%;
    }

    .kolom {
        flex: 1;
    }

    .ttd-wrapper {
        margin-top: 10mm;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }

    .ttd-box {
        width: 60mm;
        text-align: center;
    }

    .space-ttd {
        height: 25mm; /* ruang tanda tangan */
    }
</style>

</head>

<body>
<div class="halaman">

    <div class="content">
        <h2 style="text-align:center; margin-bottom: 5mm;">
            SURAT KETERANGAN
        </h2>

        <div class="row" style="margin-bottom: 4mm;">
            <div class="kolom">Nama</div>
            <div class="kolom">:  {{ $biodata['nama'] }} </div>
        </div>

        <div class="row" style="margin-bottom: 4mm;">
            <div class="kolom">Nomor RT</div>
            <div class="kolom">: {{ $namaRT }}</div>
        </div>

        <p style="text-align: justify; margin-top: 5mm;">
            Dengan ini menerangkan bahwa yang bersangkutan benar adalah warga lingkungan RT tersebut dan mengajukan
            permohonan terkait: <b> {{ $data['kategori'] }} </b>.
        </p>

        <p style="margin-top: 5mm;">
            Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>

    </div>

    <!-- TTD SELALU DI HALAMAN PERTAMA -->
    <div class="ttd-wrapper">
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <p>Ketua RT  {{ $biodata['rt'] }} </p>
            <div class="space-ttd"></div>
            <p><u>$namaRT </u></p>
        </div>

        <div class="ttd-box">
            <p> {{ now()->translatedFormat('d F Y') }} </p>
            <p>Pemohon,</p>
            <div class="space-ttd"></div>
            <p><u> {{ $biodata['nama'] }} </u></p>
        </div>
    </div>

</div>

</body>
</html>
