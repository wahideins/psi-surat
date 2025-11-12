<div id="modalRTRW" class="modal">
    <div class="modal-content">
        <h2 id="modalTitle">Tetapkan RT/RW</h2>
        <form id="formRTRW">
            @csrf
            <input type="hidden" id="uid" name="uid">
            <input type="hidden" id="tipe" name="tipe"> {{-- rt / rw --}}
            <input type="hidden" id="nomor" name="nomor">

            <div class="form-group">
                <label>Nomor</label>
                <p id="displayNomor" class="nomor-display">-</p>
            </div>

            <div class="form-group">
                <label>Nama Warga</label>
                <input type="text" id="nama" name="nama" placeholder="Ketik nama warga..." autocomplete="off">
                <ul id="resultList" class="autocomplete-list"></ul>
            </div>

            <div class="form-group">
                <label>Periode Mulai</label>
                <input type="date" id="periodeMulai" name="periode_mulai" required>
            </div>

            <div class="form-group">
                <label>Periode Akhir</label>
                <input type="date" id="periodeAkhir" name="periode_akhir" required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" id="closeModal" class="btn btn-secondary">Batal</button>
            </div>

            <button type="button" id="btnClear" class="btn-warning" title="Kosongkan Data Untuk Nomor RT Ini">
                <i class="fa-solid fa-trash" style="color: #ff0000;"></i>
            </button>
        </form>
    </div>
</div>