/* ------------------------------------------------
   TOAST NOTIFIKASI
   ------------------------------------------------ */
function tampilkanToast(pesan, tipe) {
    var toast = document.getElementById('toastNotif');
    if (!toast) return;
    toast.textContent = pesan;
    toast.className   = 'toast-notif toast-' + tipe + ' show';
    setTimeout(function () { toast.classList.remove('show'); }, 3000);
}

/* ------------------------------------------------
   BUKA / TUTUP MODAL
   ------------------------------------------------ */
function bukaModal(id) {
    var modal = document.getElementById(id);
    if (modal) modal.classList.add('show');
}
function tutupModal(id) {
    var modal = document.getElementById(id);
    if (modal) modal.classList.remove('show');
}

/* ------------------------------------------------
   SET MIN DATE ke hari ini
   ------------------------------------------------ */
function setMinHariIni(id) {
    var el = document.getElementById(id);
    if (el) el.setAttribute('min', new Date().toISOString().split('T')[0]);
}

/* ================================================
   FUNGSI MASING-MSING PAGE
   ================================================ */
document.addEventListener('DOMContentLoaded', function () {

    // -----------------------------------------------
    // TUTUP MODAL SAAT KLIK AREA GELAP (buat semua halaman)
    // -----------------------------------------------
    document.querySelectorAll('.modal-overlay').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.classList.remove('show');
        });
    });

    // -----------------------------------------------
    // RESERVASI — set min tanggal
    // -----------------------------------------------
    setMinHariIni('tanggal');

    // -----------------------------------------------
    // ANTRIAN — filter tab
    // -----------------------------------------------
    var filterTabs   = document.querySelectorAll('.filter-tab');
    var antrianCards = document.querySelectorAll('.antrian-card');
    var emptyState   = document.getElementById('emptyState');

    filterTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            filterTabs.forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');

            var filter  = this.dataset.filter;
            var visible = 0;
            antrianCards.forEach(function (card) {
                var tampil = filter === 'semua' || card.dataset.status === filter;
                card.style.display = tampil ? 'block' : 'none';
                if (tampil) visible++;
            });
            if (emptyState) emptyState.style.display = visible === 0 ? 'block' : 'none';
        });
    });

    // ANTRIAN — modal batalkan: isi hidden input reservasi_id
    document.querySelectorAll('.btn-batal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var nomor = this.dataset.nomor;
            var id    = this.dataset.id;
            var el    = document.getElementById('modalBatalNomor');
            var inp   = document.getElementById('inputBatalId');
            if (el)  el.textContent = nomor;
            if (inp) inp.value      = id;
            bukaModal('modalBatal');
        });
    });
    var btnTutupBatal = document.getElementById('btnTutupBatal');
    if (btnTutupBatal) btnTutupBatal.addEventListener('click', function () { tutupModal('modalBatal'); });

    // ANTRIAN — modal ubah: isi form dengan data card
    setMinHariIni('editTanggal');
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id       = this.dataset.id;
            var nomor    = this.dataset.nomor;
            var cabangId = this.dataset.cabangId;
            var tanggal  = this.dataset.tanggal;
            var paketId  = this.dataset.paketId;

            var elNomor   = document.getElementById('modalEditNomor');
            var elId      = document.getElementById('inputEditId');
            var elCabang  = document.getElementById('editCabang');
            var elTanggal = document.getElementById('editTanggal');
            var elPaket   = document.getElementById('editPaket-' + paketId);

            if (elNomor)   elNomor.textContent = nomor;
            if (elId)      elId.value          = id;
            if (elCabang)  elCabang.value      = cabangId;
            if (elTanggal) elTanggal.value     = tanggal;
            if (elPaket)   elPaket.checked     = true;

            bukaModal('modalEdit');
        });
    });
    var btnTutupEdit = document.getElementById('btnTutupEdit');
    if (btnTutupEdit) btnTutupEdit.addEventListener('click', function () { tutupModal('modalEdit'); });

    // -----------------------------------------------
    // AKUN — buka/tutup modal edit profil & password
    // -----------------------------------------------
    var btnEditProfil = document.getElementById('btnEditProfil');
    if (btnEditProfil) btnEditProfil.addEventListener('click', function () { bukaModal('modalEditProfil'); });

    var btnTutupEditProfil = document.getElementById('btnTutupEditProfil');
    if (btnTutupEditProfil) btnTutupEditProfil.addEventListener('click', function () { tutupModal('modalEditProfil'); });

    var btnEditPassword = document.getElementById('btnEditPassword');
    if (btnEditPassword) btnEditPassword.addEventListener('click', function () {
        // Reset field tiap kali dibuka
        ['passwordLama','passwordBaru','passwordKonfirmasi'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.value = '';
        });
        bukaModal('modalEditPassword');
    });

    var btnTutupEditPassword = document.getElementById('btnTutupEditPassword');
    if (btnTutupEditPassword) btnTutupEditPassword.addEventListener('click', function () { tutupModal('modalEditPassword'); });

        // AKUN — hapus akun
    var btnHapusAkun = document.getElementById('btnHapusAkun');
    if (btnHapusAkun) {
        btnHapusAkun.addEventListener('click', function () {
            var inp = document.getElementById('passwordKonfirm');
            if (inp) inp.value = '';
            bukaModal('modalHapusAkun');
        });
    }
    var btnTutupHapusAkun = document.getElementById('btnTutupHapusAkun');
    if (btnTutupHapusAkun) btnTutupHapusAkun.addEventListener('click', function () { tutupModal('modalHapusAkun'); });

    // AKUN — toggle show/hide password
    document.querySelectorAll('.btn-toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            if (!input) return;
            input.type       = input.type === 'password' ? 'text' : 'password';
            this.textContent = input.type === 'password' ? '👁' : '🙈';
        });
    });

});