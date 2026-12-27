// Di layar ponsel, setiap sel tabel diberi label dari judul kolomnya.
document.querySelectorAll('table').forEach((table) => {
    const heads = [...table.querySelectorAll('thead th')].map((th) => th.textContent.trim());
    if (!heads.length) return;
    table.classList.add('stack');
    table.querySelectorAll('tbody tr').forEach((row) => {
        [...row.children].forEach((cell, i) => {
            if (cell.colSpan === 1 && heads[i]) cell.dataset.label = heads[i];
        });
    });
});

// Salin kode booking / tautan
document.querySelectorAll('[data-copy]').forEach((btn) => btn.addEventListener('click', async () => {
    const label = btn.textContent;
    try { await navigator.clipboard.writeText(btn.dataset.copy); btn.textContent = 'Tersalin ✓'; }
    catch { btn.textContent = 'Gagal menyalin'; }
    setTimeout(() => (btn.textContent = label), 1800);
}));

// Katalog: favorit (disimpan di browser), urutkan, bandingkan
const list = document.getElementById('vehicle-list');
if (list) {
    const cards = [...list.children];
    let favs = [];
    try { favs = JSON.parse(localStorage.getItem('jt_favs')) || []; } catch {}
    const onlyFav = document.getElementById('only-fav');

    const paint = () => {
        const filter = onlyFav.getAttribute('aria-pressed') === 'true';
        cards.forEach((c) => {
            const on = favs.includes(c.dataset.id);
            c.querySelector('.fav').setAttribute('aria-pressed', on);
            c.querySelector('.fav').textContent = on ? '♥' : '♡';
            c.hidden = filter && !on;
        });
        document.getElementById('fav-empty').hidden = !(filter && cards.every((c) => c.hidden));
    };
    list.addEventListener('click', (e) => {
        const btn = e.target.closest('.fav');
        if (!btn) return;
        const id = btn.closest('article').dataset.id;
        favs = favs.includes(id) ? favs.filter((f) => f !== id) : [...favs, id];
        try { localStorage.setItem('jt_favs', JSON.stringify(favs)); } catch {}
        paint();
    });
    onlyFav.addEventListener('click', () => {
        onlyFav.setAttribute('aria-pressed', onlyFav.getAttribute('aria-pressed') !== 'true');
        paint();
    });
    document.getElementById('sort').addEventListener('change', (e) => {
        const by = { low: (a, b) => a.dataset.price - b.dataset.price, high: (a, b) => b.dataset.price - a.dataset.price, cap: (a, b) => b.dataset.cap - a.dataset.cap }[e.target.value];
        (by ? [...cards].sort(by) : cards).forEach((c) => list.append(c));
    });

    const compareBtn = document.getElementById('compare-btn');
    const picked = () => cards.filter((c) => c.querySelector('.cmp').checked);
    list.addEventListener('change', (e) => {
        if (picked().length > 3) e.target.checked = false;
        compareBtn.textContent = `Bandingkan (${picked().length}/3)`;
        compareBtn.disabled = picked().length < 2;
    });
    compareBtn.addEventListener('click', () => {
        const table = document.getElementById('compare-table');
        table.replaceChildren();
        [['Kendaraan', 'name'], ['Tipe', 'type'], ['Kategori', 'cat'], ['Kapasitas', 'cap'], ['Harga', 'label']].forEach(([title, key]) => {
            const row = table.insertRow();
            [title, ...picked().map((c) => c.dataset[key])].forEach((text) => {
                const cell = row.insertCell();
                cell.textContent = text;
                cell.className = 'p-2 border-b border-slate-200';
            });
        });
        document.getElementById('compare').showModal();
    });
    paint();
}
