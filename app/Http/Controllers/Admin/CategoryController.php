<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index() { return view('admin.categories.index', ['categories' => BlogCategory::withCount('posts')->paginate(20)]); }
    public function create() { return view('admin.categories.create'); }
    public function store(Request $r) {
        $data = $r->validate(['name'=>'required|string','description'=>'nullable','color'=>'nullable|string']);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        BlogCategory::create($data);
        return redirect()->route('admin.categories.index')->with('success','Category created!');
    }
    public function edit(BlogCategory $category) { return view('admin.categories.edit', compact('category')); }
    public function update(Request $r, BlogCategory $category) {
        $data = $r->validate(['name'=>'required|string','description'=>'nullable','color'=>'nullable|string']);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','Updated!');
    }
    public function destroy(BlogCategory $category) { $category->delete(); return redirect()->route('admin.categories.index')->with('success','Deleted!'); }
}
