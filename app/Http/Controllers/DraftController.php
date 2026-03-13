<?php
namespace App\Http\Controllers;
use App\Models\Team;
use App\Models\Player;
use Illuminate\Http\Request;

class DraftController extends Controller
{
    public function index()
    {
        $teams = Team::all(); 
        $availablePlayers = Player::whereNull('team_id')->get();
        $draftedPlayers = Player::whereNotNull('team_id')->with('team')->get();

        return view('draft.index', compact('teams', 'availablePlayers', 'draftedPlayers'));
    }

    public function processDraft(Request $request, $id)
    {
        $player = Player::find($id);
        $player->update(['team_id' => $request->team_id]);
        return redirect('/draft');
    }
}