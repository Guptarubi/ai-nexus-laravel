<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index() { return view('admin.hero.index', ['heroes' => HeroSection::all()]); }
    public function create() { return view('admin.hero.create'); }
    public function store(Request $r) {
        $data = $r->validate(['badge_text'=>'nullable|string','headline'=>'required|string','headline_highlight'=>'nullable|string','subheadline'=>'nullable|string','cta_primary_text'=>'required|string','cta_primary_url'=>'required|string','cta_secondary_text'=>'nullable|string','cta_secondary_url'=>'nullable|string','image'=>'nullable|image|max:2048','is_active'=>'boolean']);
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('hero','public');
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        HeroSection::create($data);
        return redirect()->route('admin.hero.index')->with('success','Hero created!');
    }
    public function edit(HeroSection $hero) { return view('admin.hero.edit', compact('hero')); }
    public function update(Request $r, HeroSection $hero) {
        $data = $r->validate(['badge_text'=>'nullable|string','headline'=>'required|string','headline_highlight'=>'nullable|string','subheadline'=>'nullable|string','cta_primary_text'=>'required|string','cta_primary_url'=>'required|string','cta_secondary_text'=>'nullable|string','cta_secondary_url'=>'nullable|string','image'=>'nullable|image|max:2048','is_active'=>'boolean']);
        if ($r->hasFile('image')) { if($hero->image) Storage::disk('public')->delete($hero->image); $data['image'] = $r->file('image')->store('hero','public'); }
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        $hero->update($data);
        return redirect()->route('admin.hero.index')->with('success','Updated!');
    }
    public function destroy(HeroSection $hero) { if($hero->image) Storage::disk('public')->delete($hero->image); $hero->delete(); return redirect()->route('admin.hero.index')->with('success','Deleted!'); }
}