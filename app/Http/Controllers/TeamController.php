<?php
namespace App\Http\Controllers;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        return view('account.team', [
            'members' => $request->user()->teamMembers()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:40'],
            'role' => ['required','string','max:64'],
        ]);
        $request->user()->teamMembers()->create($data + ['status' => 'pending']);
        return back()->with('status','Invitación enviada.');
    }

    public function destroy(Request $request, TeamMember $teamMember)
    {
        abort_unless($teamMember->owner_id === $request->user()->id, 403);
        $teamMember->delete();
        return back()->with('status','Integrante eliminado.');
    }
}
