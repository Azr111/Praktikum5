<!DOCTYPE html>
<html lang="id">
<head><title>Manajemen Tim</title></head>
<body>
    <div style="background-color: #eee; padding: 10px; margin-bottom: 20px;">
        <strong>Sistem Draft NBA:</strong> 
        <a href="/draft">Ruang Draft</a> | 
        <a href="/players">Data Pemain</a> | 
        <a href="/teams">Data Tim</a>
    </div>

    <h1>Data Master Tim Basket</h1>
    <a href="/teams/create">Tambah Tim Baru</a>
    <br><br>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Tim</th>
            <th>Kota/Asal</th>
            <th>Aksi</th>
        </tr>
        @foreach($teams as $t)
        <tr>
            <td>{{ $t->nama_tim }}</td>
            <td>{{ $t->kota }}</td>
            <td>
                <a href="/teams/{{ $t->id }}/edit">Edit</a>
                <form action="/teams/{{ $t->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus tim ini? Pemain di dalamnya akan kembali Undrafted.')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>