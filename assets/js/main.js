/* ============================================================
   BunakenDive — JavaScript murni (tanpa library).
   - Toggle menu navigasi mobile
   - Validasi form sederhana sisi klien
   - Filter kategori galeri
   - Estimasi total pemesanan (harga x jumlah orang)
   - Konfirmasi aksi hapus
   - Auto-dismiss pesan flash
   ============================================================ */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initNavToggle();
        initFormValidation();
        initGaleriFilter();
        initEstimasi();
        initConfirm();
        autoDismissFlash();
    });

    /** Toggle menu navigasi pada layar kecil. */
    function initNavToggle() {
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.querySelector('.main-nav');
        if (!toggle || !nav) return;
        toggle.addEventListener('click', function () {
            var terbuka = nav.classList.toggle('terbuka');
            toggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

    /** Validasi form bertanda [data-validate]: cek field required, email, & panjang minimal. */
    function initFormValidation() {
        var forms = document.querySelectorAll('form[data-validate]');
        forms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var ok = true;
                clearErrors(form);

                form.querySelectorAll('[required]').forEach(function (field) {
                    if (!field.value.trim()) {
                        showError(field, 'Bagian ini wajib diisi.');
                        ok = false;
                    }
                });

                var email = form.querySelector('input[type="email"]');
                if (email && email.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                    showError(email, 'Format email tidak valid.');
                    ok = false;
                }

                var min = form.querySelector('input[data-min]');
                if (min && min.value && min.value.length < parseInt(min.getAttribute('data-min'), 10)) {
                    showError(min, 'Minimal ' + min.getAttribute('data-min') + ' karakter.');
                    ok = false;
                }

                if (!ok) { e.preventDefault(); }
            });
        });
    }

    function showError(field, msg) {
        var div = document.createElement('div');
        div.className = 'field-error';
        div.textContent = msg;
        (field.parentNode || field).appendChild(div);
    }

    function clearErrors(form) {
        form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    }

    /** Filter kartu galeri berdasarkan kategori (tombol [data-filter]). */
    function initGaleriFilter() {
        var group = document.querySelector('[data-filter-group]');
        var wrap = document.querySelector('[data-filter-items]');
        if (!group || !wrap) return;

        var items = Array.prototype.slice.call(wrap.querySelectorAll('[data-kategori]'));
        var pesanKosong = document.querySelector('[data-filter-empty]');

        group.querySelectorAll('[data-filter]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-filter');

                group.querySelectorAll('[data-filter]').forEach(function (b) { b.classList.remove('aktif'); });
                btn.classList.add('aktif');

                var tampil = 0;
                items.forEach(function (item) {
                    var cocok = target === 'semua' || item.getAttribute('data-kategori') === target;
                    item.style.display = cocok ? '' : 'none';
                    if (cocok) tampil++;
                });
                if (pesanKosong) { pesanKosong.hidden = tampil !== 0; }
            });
        });
    }

    /** Hitung estimasi total pada form pemesanan (harga x jumlah orang). */
    function initEstimasi() {
        var box = document.querySelector('[data-estimasi]');
        var nilai = document.querySelector('[data-estimasi-nilai]');
        var paket = document.getElementById('paket_id');
        var jumlah = document.getElementById('jumlah_orang');
        if (!box || !nilai || !paket || !jumlah) return;

        function hitung() {
            var opt = paket.options[paket.selectedIndex];
            var harga = opt ? parseInt(opt.getAttribute('data-harga') || '0', 10) : 0;
            var orang = parseInt(jumlah.value || '0', 10);
            if (harga > 0 && orang > 0) {
                nilai.textContent = formatRupiah(harga * orang);
                box.hidden = false;
            } else {
                box.hidden = true;
            }
        }

        paket.addEventListener('change', hitung);
        jumlah.addEventListener('input', hitung);
        hitung();
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    /** Minta konfirmasi sebelum aksi penting (hapus). */
    function initConfirm() {
        document.querySelectorAll('[data-confirm]').forEach(function (el) {
            el.addEventListener('submit', function (e) {
                if (!window.confirm(el.getAttribute('data-confirm'))) {
                    e.preventDefault();
                }
            });
        });
    }

    /** Sembunyikan pesan flash setelah beberapa detik. */
    function autoDismissFlash() {
        document.querySelectorAll('.flash').forEach(function (el) {
            setTimeout(function () {
                el.style.transition = 'opacity 0.6s';
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 650);
            }, 6000);
        });
    }
})();
