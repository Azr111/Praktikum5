<?php
namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        Team::create([
            'nama_tim' => $request->nama_tim,
            'kota' => $request->kota,
        ]);
        return redirect('/teams');
    }

    public function edit($id)
    {
        $team = Team::find($id);
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        $team = Team::find($id);
        $team->update([
            'nama_tim' => $request->nama_tim,
            'kota' => $request->kota,
        ]);
        return redirect('/teams');
    }

    public function destroy($id)
    {
        $team = Team::find($id);
        $team->delete();
        return redirect('/teams');
    }
}