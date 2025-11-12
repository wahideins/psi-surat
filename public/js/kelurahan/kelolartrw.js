document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById("modalRTRW");
    const closeModal = document.getElementById("closeModal");
    const displayNomor = document.getElementById("displayNomor");
    const nomorInput = document.getElementById("nomor");
    const tipeInput = document.getElementById("tipe");
    const modalTitle = document.getElementById("modalTitle");
    const namaInput = document.getElementById("nama");
    const form = document.getElementById('formRTRW');
    const btnClear = document.getElementById('btnClear');
    const resultList = document.getElementById('resultList'); // pastikan ada <ul id="resultList"></ul> di HTML

    document.querySelectorAll('.rtrw-card').forEach(card => {
        card.addEventListener('click', () => {
            const tipe = card.dataset.tipe;
            const nomor = card.dataset.nomor;
            const nama = card.dataset.nama || '';

            tipeInput.value = tipe;
            nomorInput.value = nomor;
            namaInput.value = nama;

            modal.style.display = 'block';
        });
    });

    // ==== OPEN MODAL (RT/RW CARD) ====
    document.querySelectorAll(".nomor-rt").forEach(card => {
        card.addEventListener("click", () => {
            const nomor = card.dataset.nomor;
            modal.style.display = "flex";
            displayNomor.textContent = "RT " + nomor;
            nomorInput.value = nomor;
            tipeInput.value = "rt";
            modalTitle.textContent = "Tetapkan Ketua RT " + nomor;
        });
    });

    document.querySelectorAll(".nomor-rw").forEach(card => {
        card.addEventListener("click", () => {
            const nomor = card.dataset.nomor;
            modal.style.display = "flex";
            displayNomor.textContent = "RW " + nomor;
            nomorInput.value = nomor;
            tipeInput.value = "rw";
            modalTitle.textContent = "Tetapkan Ketua RW " + nomor;
        });
    });

    // ==== CLOSE MODAL ====
    closeModal.addEventListener("click", () => {
        modal.style.display = "none";
        resultList.style.display = "none";
    });

    // ==== AUTOCOMPLETE ====
    let timeout = null;
    namaInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(timeout);
        if (query.length < 2) {
            resultList.style.display = 'none';
            return;
        }

        timeout = setTimeout(() => {
            fetch(`/kelurahan/cari-warga?nama=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    resultList.innerHTML = '';
                    if (!Array.isArray(data) || data.length === 0) {
                        resultList.style.display = 'none';
                        return;
                    }
                    data.forEach(warga => {
                        const li = document.createElement('li');
                        li.textContent = warga.nama;
                        li.dataset.uid = warga.uid || warga.id;
                        li.addEventListener('click', () => {
                            namaInput.value = warga.nama;
                            document.getElementById('uid').value = li.dataset.uid;
                            resultList.innerHTML = '';
                            resultList.style.display = 'none';
                        });
                        resultList.appendChild(li);
                    });
                    resultList.style.display = 'block';
                })
                .catch(() => resultList.style.display = 'none');
        }, 400);
    });

    // ==== SUBMIT (SIMPAN RTRW) ====
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const btnSubmit = form.querySelector('button[type="submit"]');
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        try {
            const response = await fetch(`/kelurahan/simpan-rtrw`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': formData.get('_token') },
                body: formData
            });

            const result = await response.json().catch(() => ({}));
            if (result.success) {
                alert(result.message);
                modal.style.display = 'none';
                location.reload();
            } else {
                alert(result.message || 'Gagal menyimpan data.');
            }
        } catch (err) {
            alert('Kesalahan jaringan: ' + err.message);
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Simpan';
        }
    });

    // ==== CLEAR RTRW ====
    btnClear.addEventListener('click', async function() {
        const tipe = tipeInput.value;
        const nomor = nomorInput.value;
        const token = document.querySelector('input[name="_token"]').value;

        if (!tipe || !nomor) {
            alert('Tipe dan nomor harus diisi terlebih dahulu.');
            return;
        }

        if (!confirm(`Apakah Anda yakin ingin mengosongkan data ketua ${tipe.toUpperCase()} ${nomor}?`)) {
            return;
        }

        btnClear.disabled = true;
        btnClear.textContent = 'Mengosongkan...';

        try {
            const response = await fetch(`/kelurahan/clear-rtrw`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ tipe, nomor })
            });

            const result = await response.json().catch(() => ({}));

            if (result.success) {
                alert(result.message);
                modal.style.display = 'none';
                location.reload();
            } else {
                alert(result.message || 'Gagal mengosongkan data.');
            }
        } catch (err) {
            alert('Kesalahan koneksi: ' + err.message);
        } finally {
            btnClear.disabled = false;
            btnClear.textContent = 'Kosongkan';
        }
    });
});
