const API_URL = '/lab10_php_oop/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';
    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }
        container.replaceChildren();
        result.data.forEach((barang) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            judul.textContent = barang.nama;
            isi.textContent = `${barang.kategori} | Harga jual: Rp ${Number(barang.harga_jual).toLocaleString('id-ID')} | Stok: ${barang.stok}`;
            item.append(judul, isi);
            container.appendChild(item);
        });
        if (result.data.length === 0) {
            container.textContent = 'Belum ada data barang.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

const form = document.getElementById('form-artikel');
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {};
    ['nama', 'kategori', 'harga_beli', 'harga_jual', 'stok'].forEach((id) => {
        payload[id] = document.getElementById(id).value.trim();
    });
    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Mengirim data...';
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': form.dataset.csrf
            },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        pesan.textContent = result.message;
        form.reset();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});

document.addEventListener('DOMContentLoaded', loadArtikel);
