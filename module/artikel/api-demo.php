<h2>Daftar Artikel dari API</h2>

<h3>Tambah Artikel Baru</h3>

<form id="form-artikel">
    <div>
        <label for="judul">Judul Artikel:</label><br>
        <input type="text" id="judul" name="judul" required>
    </div>

    <br>

    <div>
        <label for="isi">Isi Artikel:</label><br>
        <textarea id="isi" name="isi" rows="5" required></textarea>
    </div>

    <br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-artikel" aria-live="polite"></p>

<hr>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10web_backup/assets/js/artikel-api.js" defer></script>