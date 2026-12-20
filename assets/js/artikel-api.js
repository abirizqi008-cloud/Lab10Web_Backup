async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    if (!container) {
        console.error('Elemen daftar-artikel tidak ditemukan.');
        return;
    }

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/lab10web_backup/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.append(judul, isi);
            container.appendChild(item);
        });

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-artikel');

    if (!form || !pesan) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const judul = document.getElementById('judul').value.trim();
        const isi = document.getElementById('isi').value.trim();

        pesan.textContent = 'Menyimpan artikel...';

        try {
            const response = await fetch('/lab10web_backup/api/artikel.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ judul, isi })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Gagal menyimpan artikel');
            }

            pesan.textContent = result.message;
            form.reset();

            await loadArtikel();

        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
});