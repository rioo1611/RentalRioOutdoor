<script>
document.querySelectorAll('[data-alat-card]').forEach(card => {
    const imgEl = card.querySelector('[data-alat-img]');
    const labelEl = card.querySelector('[data-warna-label]');
    const inputEl = card.querySelector('[data-warna-input]');
    const variantBtns = card.querySelectorAll('[data-variant-btn]');
    const specBtn = card.querySelector('[data-spec-btn]');

    const resetBtnStyles = () => {
        variantBtns.forEach(b => {
            b.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition border-slate-200 bg-white text-slate-700 hover:border-slate-400';
        });
    };

    variantBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const nama = btn.dataset.variantName;
            const gambar = btn.dataset.variantImg;
            if (imgEl && gambar) imgEl.src = gambar;
            if (labelEl) labelEl.textContent = nama;
            if (inputEl) inputEl.value = nama;

            resetBtnStyles();
            btn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition border-blue-600 bg-blue-50 text-blue-700 ring-1 ring-blue-600';
        });
    });

    if (specBtn && imgEl) {
        specBtn.addEventListener('click', () => {
            imgEl.src = specBtn.dataset.specImg;
        });
    }
});
</script>
