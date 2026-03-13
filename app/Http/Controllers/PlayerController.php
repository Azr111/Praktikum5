<?php
namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::all();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        return view('players.create');
    }

    public function store(Request $request)
    {
        Player::create([
            'nama_pemain' => $request->nama_pemain,
            'posisi' => $request->posisi,
        ]);
        return redirect('/players');
    }

    public function edit($id)
    {
        $player = Player::find($id);
        return view('players.edit', compact('player'));
    }

    public function update(Request $request, $id)
    {
        $player = Player::find($id);
        $player->update([
            'nama_pemain' => $request->nama_pemain,
            'posisi' => $request->posisi,
        ]);
        return redirect('/players');
    }

    public function destroy($id)
    {
        $player = Player::find($id);
        $player->delete();
        return redirect('/players');
    }
}