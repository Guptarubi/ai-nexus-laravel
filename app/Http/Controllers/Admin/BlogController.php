<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index() { return view('admin.blog.index', ['posts' => BlogPost::with('category','author')->latest()->paginate(15)]); }
    public function create() { return view('admin.blog.create', ['categories' => BlogCategory::where('is_active',true)->get(), 'tags' => Tag::all()]); }
    public function store(Request $r) {
        $data = $r->validate(['blog_category_id'=>'required|exists:blog_categories,id','title'=>'required|string','excerpt'=>'nullable|string','content'=>'required|string','featured_image'=>'nullable|image|max:3072','seo_title'=>'nullable|string','seo_description'=>'nullable|string','seo_keywords'=>'nullable|string','status'=>'required|in:draft,published','is_featured'=>'boolean','tags'=>'nullable|array']);
        $data['slug'] = Str::slug($data['title']);
        $data['user_id'] = auth()->id();
        $data['is_featured'] = $r->has('is_featured') ? 1 : 0;
        if ($data['status'] === 'published') $data['published_at'] = now();
        if ($r->hasFile('featured_image')) $data['featured_image'] = $r->file('featured_image')->store('blog','public');
        $post = BlogPost::create($data);
        if ($r->tags) $post->tags()->sync($r->tags);
        return redirect()->route('admin.blog.index')->with('success','Post created!');
    }
    public function edit(BlogPost $blog) { return view('admin.blog.edit', ['blog'=>$blog,'categories'=>BlogCategory::where('is_active',true)->get(),'tags'=>Tag::all()]); }
    public function update(Request $r, BlogPost $blog) {
        $data = $r->validate(['blog_category_id'=>'required|exists:blog_categories,id','title'=>'required|string','excerpt'=>'nullable|string','content'=>'required|string','featured_image'=>'nullable|image|max:3072','seo_title'=>'nullable|string','seo_description'=>'nullable|string','seo_keywords'=>'nullable|string','status'=>'required|in:draft,published','is_featured'=>'boolean','tags'=>'nullable|array']);
        $data['is_featured'] = $r->has('is_featured') ? 1 : 0;
        if ($data['status']==='published' && !$blog->published_at) $data['published_at'] = now();
        if ($r->hasFile('featured_image')) { if($blog->featured_image) Storage::disk('public')->delete($blog->featured_image); $data['featured_image'] = $r->file('featured_image')->store('blog','public'); }
        $blog->update($data);
        $blog->tags()->sync($r->tags ?? []);
        return redirect()->route('admin.blog.index')->with('success','Updated!');
    }
    public function destroy(BlogPost $blog) { if($blog->featured_image) Storage::disk('public')->delete($blog->featured_image); $blog->tags()->detach(); $blog->delete(); return redirect()->route('admin.blog.index')->with('success','Deleted!'); }
}