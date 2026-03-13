<!DOCTYPE html>
<html lang="id">
<head><title>Sistem Draft Bola Basket</title></head>
<body>
    <h1>Draft Room: Pemain Tersedia (Undrafted)</h1>
      <div style="background-color: #eee; padding: 10px; margin-bottom: 20px;">
        <strong>Sistem Draft NBA:</strong> 
        <a href="/draft">Ruang Draft</a> | 
        <a href="/players">Data Pemain</a> | 
        <a href="/teams">Data Tim</a>
    </div>
    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Prospek</th>
            <th>Asal Kampus</th>
            <th>Posisi</th>
            <th>Aksi (Pilih Tim)</th>
        </tr>
        @forelse($availablePlayers as $player)
        <tr>
            <td>{{ $player->nama_pemain }}</td>
            <td>{{ $player->asal_kampus }}</td>
            <td>{{ $player->posisi }}</td>
            <td>
                <form action="/draft/{{ $player->id }}" method="POST">
                    @csrf
                    <select name="team_id" required>
                        <option value="">-- Pilih Tim --</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->nama_tim }} ({{ $team->kota }})</option>
                        @endforeach
                    </select>
                    <button type="submit">Draft Pemain Ini!</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4">Tidak ada prospek tersedia.</td></tr>
        @endforelse
    </table>

    <hr>

    <h1>Hasil Draft Sementara</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Pemain</th>
            <th>Posisi</th>
            <th>Tim yang Memilih</th>
        </tr>
        @foreach($draftedPlayers as $drafted)
        <tr>
            <td>{{ $drafted->nama_pemain }}</td>
            <td>{{ $drafted->posisi }}</td>
            <td><strong>{{ $drafted->team->nama_tim }}</strong></td>
        </tr>
        @endforeach
    </table>
</body>
</html>