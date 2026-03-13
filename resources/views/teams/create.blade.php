<!DOCTYPE html>
<html lang="id">
<head><title>Tambah Tim</title></head>
<body>
    <h1>Tambah Tim Baru</h1>
    <form action="/teams" method="POST">
        @csrf
        <label>Nama Tim (Misal: Lakers):</label><br>
        <input type="text" name="nama_tim" required><br><br>
        
        <label>Kota (Misal: Los Angeles):</label><br>
        <input type="text" name="kota" required><br><br>
        
        <button type="submit">Simpan Tim</button>
    </form>
</body>
</html>