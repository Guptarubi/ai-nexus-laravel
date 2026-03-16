<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\{BlogPost, BlogCategory, Tag, Service, HeroSection, TeamMember, Testimonial, Contact, Subscriber, Setting};

// ════════════════════════════════════════════════════════════════
// DashboardController
// ════════════════════════════════════════════════════════════════
class DashboardController extends Controller {
    public function index() {
        $stats = [
            'total_posts'       => BlogPost::count(),
            'published_posts'   => BlogPost::where('status','published')->count(),
            'total_services'    => Service::count(),
            'total_team'        => TeamMember::count(),
            'total_contacts'    => Contact::count(),
            'unread_contacts'   => Contact::where('is_read',false)->count(),
            'subscribers'       => Subscriber::where('is_active',true)->count(),
            'total_testimonials'=> Testimonial::count(),
        ];
        $recent_posts    = BlogPost::with('category')->latest()->take(5)->get();
        $recent_contacts = Contact::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','recent_posts','recent_contacts'));
    }
}

// ════════════════════════════════════════════════════════════════
// HeroController
// ════════════════════════════════════════════════════════════════
class HeroController extends Controller {
    public function index()  { return view('admin.hero.index', ['heroes' => HeroSection::all()]); }
    public function create() { return view('admin.hero.create'); }

    public function store(Request $r) {
        $data = $r->validate([
            'badge_text'=>'nullable|string|max:100',
            'headline'=>'required|string|max:255',
            'headline_highlight'=>'nullable|string|max:100',
            'subheadline'=>'nullable|string',
            'cta_primary_text'=>'required|string',
            'cta_primary_url'=>'required|string',
            'cta_secondary_text'=>'nullable|string',
            'cta_secondary_url'=>'nullable|string',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'=>'boolean',
        ]);
        if ($r->hasFile('image')) {
            $data['image'] = $r->file('image')->store('hero','public');
        }
        HeroSection::create($data);
        return redirect()->route('admin.hero.index')->with('success','Hero section created!');
    }

    public function edit(HeroSection $hero) { return view('admin.hero.edit', compact('hero')); }

    public function update(Request $r, HeroSection $hero) {
        $data = $r->validate([
            'badge_text'=>'nullable|string|max:100',
            'headline'=>'required|string|max:255',
            'headline_highlight'=>'nullable|string|max:100',
            'subheadline'=>'nullable|string',
            'cta_primary_text'=>'required|string',
            'cta_primary_url'=>'required|string',
            'cta_secondary_text'=>'nullable|string',
            'cta_secondary_url'=>'nullable|string',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'=>'boolean',
        ]);
        if ($r->hasFile('image')) {
            if ($hero->image) Storage::disk('public')->delete($hero->image);
            $data['image'] = $r->file('image')->store('hero','public');
        }
        $hero->update($data);
        return redirect()->route('admin.hero.index')->with('success','Hero section updated!');
    }

    public function destroy(HeroSection $hero) {
        if ($hero->image) Storage::disk('public')->delete($hero->image);
        $hero->delete();
        return redirect()->route('admin.hero.index')->with('success','Deleted!');
    }
}

// ════════════════════════════════════════════════════════════════
// ServiceController
// ════════════════════════════════════════════════════════════════
class ServiceController extends Controller {
    public function index()  { return view('admin.services.index', ['services' => Service::orderBy('sort_order')->paginate(15)]); }
    public function create() { return view('admin.services.create'); }

    public function store(Request $r) {
        $data = $r->validate([
            'title'=>'required|string|max:255',
            'short_description'=>'required|string',
            'description'=>'nullable|string',
            'icon'=>'nullable|string|max:100',
            'image'=>'nullable|image|max:2048',
            'color'=>'nullable|string|max:20',
            'sort_order'=>'integer|min:0',
            'is_active'=>'boolean',
            'is_featured'=>'boolean',
        ]);
        $data['slug'] = Str::slug($data['title']);
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('services','public');
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success','Service created!');
    }

    public function edit(Service $service) { return view('admin.services.edit', compact('service')); }

    public function update(Request $r, Service $service) {
        $data = $r->validate([
            'title'=>'required|string|max:255',
            'short_description'=>'required|string',
            'description'=>'nullable|string',
            'icon'=>'nullable|string|max:100',
            'image'=>'nullable|image|max:2048',
            'color'=>'nullable|string|max:20',
            'sort_order'=>'integer|min:0',
            'is_active'=>'boolean',
            'is_featured'=>'boolean',
        ]);
        $data['slug'] = Str::slug($data['title']);
        if ($r->hasFile('image')) {
            if ($service->image) Storage::disk('public')->delete($service->image);
            $data['image'] = $r->file('image')->store('services','public');
        }
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success','Service updated!');
    }

    public function destroy(Service $service) {
        if ($service->image) Storage::disk('public')->delete($service->image);
        $service->delete();
        return redirect()->route('admin.services.index')->with('success','Deleted!');
    }
}

// ════════════════════════════════════════════════════════════════
// BlogController (Admin)
// ════════════════════════════════════════════════════════════════
class BlogController extends Controller {
    public function index() {
        $posts = BlogPost::with('category','author')->latest()->paginate(15);
        return view('admin.blog.index', compact('posts'));
    }
    public function create() {
        $categories = BlogCategory::where('is_active',true)->get();
        $tags = Tag::all();
        return view('admin.blog.create', compact('categories','tags'));
    }
    public function store(Request $r) {
        $data = $r->validate([
            'blog_category_id'=>'required|exists:blog_categories,id',
            'title'=>'required|string|max:255',
            'excerpt'=>'nullable|string',
            'content'=>'required|string',
            'featured_image'=>'nullable|image|max:3072',
            'seo_title'=>'nullable|string|max:255',
            'seo_description'=>'nullable|string|max:500',
            'seo_keywords'=>'nullable|string',
            'status'=>'required|in:draft,published',
            'is_featured'=>'boolean',
            'tags'=>'nullable|array',
            'tags.*'=>'exists:tags,id',
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['user_id'] = auth()->id();
        if ($data['status'] === 'published') $data['published_at'] = now();
        if ($r->hasFile('featured_image')) $data['featured_image'] = $r->file('featured_image')->store('blog','public');
        $post = BlogPost::create($data);
        if ($r->tags) $post->tags()->sync($r->tags);
        return redirect()->route('admin.blog.index')->with('success','Blog post created!');
    }
    public function edit(BlogPost $blog) {
        $categories = BlogCategory::where('is_active',true)->get();
        $tags = Tag::all();
        return view('admin.blog.edit', compact('blog','categories','tags'));
    }
    public function update(Request $r, BlogPost $blog) {
        $data = $r->validate([
            'blog_category_id'=>'required|exists:blog_categories,id',
            'title'=>'required|string|max:255',
            'excerpt'=>'nullable|string',
            'content'=>'required|string',
            'featured_image'=>'nullable|image|max:3072',
            'seo_title'=>'nullable|string|max:255',
            'seo_description'=>'nullable|string|max:500',
            'seo_keywords'=>'nullable|string',
            'status'=>'required|in:draft,published',
            'is_featured'=>'boolean',
            'tags'=>'nullable|array',
        ]);
        if ($data['status'] === 'published' && !$blog->published_at) $data['published_at'] = now();
        if ($r->hasFile('featured_image')) {
            if ($blog->featured_image) Storage::disk('public')->delete($blog->featured_image);
            $data['featured_image'] = $r->file('featured_image')->store('blog','public');
        }
        $blog->update($data);
        $blog->tags()->sync($r->tags ?? []);
        return redirect()->route('admin.blog.index')->with('success','Blog post updated!');
    }
    public function destroy(BlogPost $blog) {
        if ($blog->featured_image) Storage::disk('public')->delete($blog->featured_image);
        $blog->tags()->detach();
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success','Deleted!');
    }
}

// ════════════════════════════════════════════════════════════════
// CategoryController
// ════════════════════════════════════════════════════════════════
class CategoryController extends Controller {
    public function index()  { return view('admin.categories.index', ['categories' => BlogCategory::withCount('posts')->paginate(20)]); }
    public function create() { return view('admin.categories.create'); }
    public function store(Request $r) {
        $data = $r->validate(['name'=>'required|string|max:255','description'=>'nullable','color'=>'nullable|string','is_active'=>'boolean']);
        $data['slug'] = Str::slug($data['name']);
        BlogCategory::create($data);
        return redirect()->route('admin.categories.index')->with('success','Category created!');
    }
    public function edit(BlogCategory $category) { return view('admin.categories.edit', compact('category')); }
    public function update(Request $r, BlogCategory $category) {
        $data = $r->validate(['name'=>'required|string|max:255','description'=>'nullable','color'=>'nullable|string','is_active'=>'boolean']);
        $data['slug'] = Str::slug($data['name']);
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','Updated!');
    }
    public function destroy(BlogCategory $category) { $category->delete(); return redirect()->route('admin.categories.index')->with('success','Deleted!'); }
}

// ════════════════════════════════════════════════════════════════
// TeamController
// ════════════════════════════════════════════════════════════════
class TeamController extends Controller {
    public function index()  { return view('admin.team.index', ['members' => TeamMember::orderBy('sort_order')->paginate(20)]); }
    public function create() { return view('admin.team.create'); }
    public function store(Request $r) {
        $data = $r->validate(['name'=>'required|string|max:255','role'=>'required|string|max:255','bio'=>'nullable|string','photo'=>'nullable|image|max:2048','linkedin'=>'nullable|string','twitter'=>'nullable|string','github'=>'nullable|string','sort_order'=>'integer','is_active'=>'boolean']);
        if ($r->hasFile('photo')) $data['photo'] = $r->file('photo')->store('team','public');
        TeamMember::create($data);
        return redirect()->route('admin.team.index')->with('success','Team member added!');
    }
    public function edit(TeamMember $team) { return view('admin.team.edit', compact('team')); }
    public function update(Request $r, TeamMember $team) {
        $data = $r->validate(['name'=>'required|string|max:255','role'=>'required|string|max:255','bio'=>'nullable|string','photo'=>'nullable|image|max:2048','linkedin'=>'nullable|string','twitter'=>'nullable|string','github'=>'nullable|string','sort_order'=>'integer','is_active'=>'boolean']);
        if ($r->hasFile('photo')) { if($team->photo) Storage::disk('public')->delete($team->photo); $data['photo'] = $r->file('photo')->store('team','public'); }
        $team->update($data);
        return redirect()->route('admin.team.index')->with('success','Updated!');
    }
    public function destroy(TeamMember $team) { if($team->photo) Storage::disk('public')->delete($team->photo); $team->delete(); return redirect()->route('admin.team.index')->with('success','Deleted!'); }
}

// ════════════════════════════════════════════════════════════════
// ContactController (Admin)
// ════════════════════════════════════════════════════════════════
class AdminContactController extends Controller {
    public function index()  { return view('admin.contacts.index', ['contacts' => Contact::latest()->paginate(20)]); }
    public function show(Contact $contact) { $contact->update(['is_read'=>true,'read_at'=>now()]); return view('admin.contacts.show', compact('contact')); }
    public function destroy(Contact $contact) { $contact->delete(); return redirect()->route('admin.contacts.index')->with('success','Deleted!'); }
}

// ════════════════════════════════════════════════════════════════
// SettingController
// ════════════════════════════════════════════════════════════════
class SettingController extends Controller {
    public function index() {
        $settings = Setting::pluck('value','key');
        return view('admin.settings.index', compact('settings'));
    }
    public function update(Request $r) {
        $keys = ['site_name','site_tagline','site_email','site_phone','site_address',
                 'facebook','twitter','linkedin','instagram','youtube',
                 'seo_title','seo_description','seo_keywords','google_analytics'];
        foreach ($keys as $key) {
            Setting::set($key, $r->input($key));
        }
        if ($r->hasFile('site_logo')) {
            $path = $r->file('site_logo')->store('settings','public');
            Setting::set('site_logo', $path);
        }
        return redirect()->route('admin.settings.index')->with('success','Settings saved!');
    }
}

// ════════════════════════════════════════════════════════════════
// UploadController (for TinyMCE image upload)
// ════════════════════════════════════════════════════════════════
class UploadController extends Controller {
    public function store(Request $r) {
        $r->validate(['file'=>'required|image|max:5120']);
        $path = $r->file('file')->store('uploads','public');
        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }
}
