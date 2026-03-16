<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Tag;

class BlogController extends Controller
{
    public function index(Request $r)
    {
        $query = BlogPost::published()->with('category', 'tags')->latest('published_at');
        $categories = BlogCategory::where('is_active', true)->withCount(['posts' => fn($q) => $q->published()])->get();
        $tags = Tag::withCount('posts')->orderBy('posts_count', 'desc')->take(20)->get();
        if ($r->search) {
            $query->where(fn($q) => $q->where('title', 'like', "%{$r->search}%")->orWhere('excerpt', 'like', "%{$r->search}%"));
        }
        $posts = $query->paginate(9);
        return view('frontend.blog.index', compact('posts', 'categories', 'tags'));
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->with('category', 'author', 'tags')->firstOrFail();
        $post->increment('views');
        $related = BlogPost::published()->where('blog_category_id', $post->blog_category_id)->where('id', '!=', $post->id)->take(3)->get();
        return view('frontend.blog.show', compact('post', 'related'));
    }

    public function category(string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();
        $posts = BlogPost::published()->where('blog_category_id', $category->id)->with('category')->paginate(9);
        return view('frontend.blog.category', compact('category', 'posts'));
    }

    public function tag(string $slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        $posts = $tag->posts()->published()->with('category')->paginate(9);
        return view('frontend.blog.tag', compact('tag', 'posts'));
    }
}