<!DOCTYPE html>
<html lang="id">
<head><title>Edit Tim</title></head>
<body>
    <h1>Edit Data Tim</h1>
    <form action="/teams/{{ $team->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Tim:</label><br>
        <input type="text" name="nama_tim" value="{{ $team->nama_tim }}" required><br><br>
        
        <label>Kota:</label><br>
        <input type="text" name="kota" value="{{ $team->kota }}" required><br><br>
        
        <button type="submit">Update Tim</button>
    </form>
</body>
</html>