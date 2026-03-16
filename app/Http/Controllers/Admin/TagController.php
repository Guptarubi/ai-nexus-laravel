<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index() { return view('admin.tags.index', ['tags' => Tag::withCount('posts')->paginate(30)]); }
    public function create() { return view('admin.tags.create'); }
    public function store(Request $r) {
        $r->validate(['name'=>'required|string|max:100']);
        Tag::create(['name'=>$r->name,'slug'=>Str::slug($r->name)]);
        return redirect()->route('admin.tags.index')->with('success','Tag added!');
    }
    public function edit(Tag $tag) { return view('admin.tags.edit', compact('tag')); }
    public function update(Request $r, Tag $tag) {
        $r->validate(['name'=>'required|string|max:100']);
        $tag->update(['name'=>$r->name,'slug'=>Str::slug($r->name)]);
        return redirect()->route('admin.tags.index')->with('success','Updated!');
    }
    public function destroy(Tag $tag) { $tag->delete(); return redirect()->route('admin.tags.index')->with('success','Deleted!'); }
}