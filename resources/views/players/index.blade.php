<!DOCTYPE html>
<html lang="id">
<head><title>Manajemen Pemain</title></head>
<body>
    <h1>Data Master Pemain (Rookie)</h1>
    <div style="background-color: #eee; padding: 10px; margin-bottom: 20px;">
        <strong>Sistem Draft NBA:</strong> 
        <a href="/draft">Ruang Draft</a> | 
        <a href="/players">Data Pemain</a> | 
        <a href="/teams">Data Tim</a>
    </div>
    <br><br>
  
    
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Pemain</th>
            <th>Posisi</th>
            <th>Status Tim</th>
            <th>Aksi</th>
        </tr>
        @foreach($players as $p)
        <tr>
            <td>{{ $p->nama_pemain }}</td>
            <td>{{ $p->posisi }}</td>
            <td>{{ $p->team_id ? $p->team->nama_tim : 'Undrafted' }}</td>
            <td>
                <a href="/players/{{ $p->id }}/edit">Edit</a>
                <form action="/players/{{ $p->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus pemain ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>