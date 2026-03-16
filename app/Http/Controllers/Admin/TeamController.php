<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index() { return view('admin.team.index', ['members' => TeamMember::orderBy('sort_order')->paginate(20)]); }
    public function create() { return view('admin.team.create'); }
    public function store(Request $r) {
        $data = $r->validate(['name'=>'required|string','role'=>'required|string','bio'=>'nullable|string','photo'=>'nullable|image|max:2048','linkedin'=>'nullable|string','twitter'=>'nullable|string','github'=>'nullable|string','sort_order'=>'integer']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        if ($r->hasFile('photo')) $data['photo'] = $r->file('photo')->store('team','public');
        TeamMember::create($data);
        return redirect()->route('admin.team.index')->with('success','Member added!');
    }
    public function edit(TeamMember $team) { return view('admin.team.edit', compact('team')); }
    public function update(Request $r, TeamMember $team) {
        $data = $r->validate(['name'=>'required|string','role'=>'required|string','bio'=>'nullable|string','photo'=>'nullable|image|max:2048','linkedin'=>'nullable|string','twitter'=>'nullable|string','github'=>'nullable|string','sort_order'=>'integer']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        if ($r->hasFile('photo')) { if($team->photo) Storage::disk('public')->delete($team->photo); $data['photo'] = $r->file('photo')->store('team','public'); }
        $team->update($data);
        return redirect()->route('admin.team.index')->with('success','Updated!');
    }
    public function destroy(TeamMember $team) { if($team->photo) Storage::disk('public')->delete($team->photo); $team->delete(); return redirect()->route('admin.team.index')->with('success','Deleted!'); }
}
