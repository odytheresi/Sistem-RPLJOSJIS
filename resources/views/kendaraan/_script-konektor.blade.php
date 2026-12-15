<style>
    .connector-option:has(input:disabled){opacity:.5}
    .connector-option:has(input:disabled) label{cursor:not-allowed}
    .konektor-info{margin:8px 0 0;font-size:12.5px;color:var(--muted)}
    .field-error{color:#b42318;font-size:12.5px;margin-top:6px}
</style>
<script>
(function () {
    const MAKS = {{ (int) config('ev.konektor_maks', 2) }};
    const kotak = Array.from(document.querySelectorAll('input[name="tipe_konektor[]"]'));
    if (!kotak.length) return;

    const form = kotak[0].closest('form');
    const info = document.getElementById('infoKonektor');
    const pesan = document.getElementById('pesanKonektor');

    function jumlahDipilih() {
        return kotak.filter(k => k.checked).length;
    }

    function perbarui() {
        const n = jumlahDipilih();
        kotak.forEach(k => { k.disabled = n >= MAKS && !k.checked; });
        if (info) info.textContent = 'Dipilih ' + n + ' dari maksimal ' + MAKS + ' tipe konektor.';
        if (n > 0 && pesan) pesan.textContent = '';
    }

    kotak.forEach(k => k.addEventListener('change', perbarui));

    form.addEventListener('submit', function (e) {
        if (jumlahDipilih() < 1) {
            e.preventDefault();
            if (pesan) pesan.textContent = 'Pilih minimal 1 tipe konektor.';
            kotak[0].closest('.field').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    perbarui();
})();
</script>