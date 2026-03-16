<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{HeroSection, Service, BlogPost, BlogCategory, Tag, TeamMember, Testimonial, Contact, Subscriber};

// ════════════════════════════════════════════════════════════════
// HomeController
// ════════════════════════════════════════════════════════════════
class HomeController extends Controller {
    public function index() {
        $hero         = HeroSection::where('is_active',true)->first();
        $services     = Service::where('is_active',true)->orderBy('sort_order')->take(6)->get();
        $featured_posts = BlogPost::published()->featured()->with('category')->take(3)->get();
        $latest_posts = BlogPost::published()->with('category')->latest('published_at')->take(6)->get();
        $team         = TeamMember::where('is_active',true)->orderBy('sort_order')->take(4)->get();
        $testimonials = Testimonial::where('is_active',true)->orderBy('sort_order')->get();
        return view('frontend.home', compact('hero','services','featured_posts','latest_posts','team','testimonials'));
    }

    public function services() {
        $services = Service::where('is_active',true)->orderBy('sort_order')->paginate(12);
        return view('frontend.services', compact('services'));
    }

    public function team() {
        $members = TeamMember::where('is_active',true)->orderBy('sort_order')->get();
        return view('frontend.team', compact('members'));
    }

    public function about() {
        $team = TeamMember::where('is_active',true)->orderBy('sort_order')->get();
        return view('frontend.about', compact('team'));
    }
}

// ════════════════════════════════════════════════════════════════
// BlogController (Frontend)
// ════════════════════════════════════════════════════════════════
class BlogController extends Controller {
    public function index(Request $r) {
        $query      = BlogPost::published()->with('category','tags')->latest('published_at');
        $categories = BlogCategory::where('is_active',true)->withCount(['posts'=>fn($q)=>$q->published()])->get();
        $tags       = Tag::withCount('posts')->orderBy('posts_count','desc')->take(20)->get();
        if ($r->search) {
            $query->where(fn($q) => $q->where('title','like',"%{$r->search}%")->orWhere('excerpt','like',"%{$r->search}%"));
        }
        $posts = $query->paginate(9);
        return view('frontend.blog.index', compact('posts','categories','tags'));
    }

    public function show(string $slug) {
        $post = BlogPost::published()->where('slug',$slug)->with('category','author','tags')->firstOrFail();
        $post->increment('views');
        $related = BlogPost::published()->where('blog_category_id',$post->blog_category_id)->where('id','!=',$post->id)->take(3)->get();
        return view('frontend.blog.show', compact('post','related'));
    }

    public function category(string $slug) {
        $category = BlogCategory::where('slug',$slug)->firstOrFail();
        $posts    = BlogPost::published()->where('blog_category_id',$category->id)->with('category')->paginate(9);
        return view('frontend.blog.category', compact('category','posts'));
    }

    public function tag(string $slug) {
        $tag   = Tag::where('slug',$slug)->firstOrFail();
        $posts = $tag->posts()->published()->with('category')->paginate(9);
        return view('frontend.blog.tag', compact('tag','posts'));
    }
}

// ════════════════════════════════════════════════════════════════
// ContactController (Frontend)
// ════════════════════════════════════════════════════════════════
class ContactController extends Controller {
    public function index() { return view('frontend.contact'); }

    public function store(Request $r) {
        $data = $r->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);
        Contact::create($data);
        // Optionally send email notification here
        return back()->with('success','Your message has been sent! We\'ll get back to you soon.');
    }

    public function subscribe(Request $r) {
        $r->validate(['email' => 'required|email|unique:subscribers,email']);
        Subscriber::create(['email' => $r->email]);
        return back()->with('subscribed','Thank you for subscribing!');
    }
}
