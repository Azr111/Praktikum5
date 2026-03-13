<!DOCTYPE html>
<html lang="id">
<head><title>Tambah Pemain</title></head>
<body>
    <h1>Tambah Prospek Pemain Baru</h1>
    <form action="/players" method="POST">
        @csrf
        <label>Nama Pemain:</label><br>
        <input type="text" name="nama_pemain" required><br><br>
        
        <label>Posisi (PG/SG/SF/PF/C):</label><br>
        <input type="text" name="posisi" required><br><br>
        
        <button type="submit">Simpan Pemain</button>
    </form>
</body>
</html>