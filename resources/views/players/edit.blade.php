<!DOCTYPE html>
<html lang="id">
<head><title>Edit Pemain</title></head>
<body>
    <h1>Edit Data Pemain</h1>
    <form action="/players/{{ $player->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Pemain:</label><br>
        <input type="text" name="nama_pemain" value="{{ $player->nama_pemain }}" required><br><br>
        
        <label>Posisi:</label><br>
        <input type="text" name="posisi" value="{{ $player->posisi }}" required><br><br>
        
        <button type="submit">Update Data</button>
    </form>
</body>
</html>