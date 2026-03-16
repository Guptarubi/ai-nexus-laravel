<?php
// app/Http/Controllers/Admin/SubscriberController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(30);
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
        return redirect()->route('admin.subscribers.index')->with('success', 'Subscriber removed.');
    }
}


// app/Http/Controllers/Admin/TestimonialController.php
class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = \App\Models\Testimonial::orderBy('sort_order')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create() { return view('admin.testimonials.create'); }

    public function store(\Illuminate\Http\Request $r)
    {
        $data = $r->validate([
            'name'       => 'required|string|max:255',
            'company'    => 'nullable|string|max:255',
            'role'       => 'nullable|string|max:255',
            'content'    => 'required|string',
            'avatar'     => 'nullable|image|max:2048',
            'rating'     => 'integer|min:1|max:5',
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ]);
        if ($r->hasFile('avatar')) $data['avatar'] = $r->file('avatar')->store('testimonials','public');
        \App\Models\Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added!');
    }

    public function edit(\App\Models\Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(\Illuminate\Http\Request $r, \App\Models\Testimonial $testimonial)
    {
        $data = $r->validate([
            'name'       => 'required|string|max:255',
            'company'    => 'nullable|string|max:255',
            'role'       => 'nullable|string|max:255',
            'content'    => 'required|string',
            'avatar'     => 'nullable|image|max:2048',
            'rating'     => 'integer|min:1|max:5',
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ]);
        if ($r->hasFile('avatar')) {
            if ($testimonial->avatar) \Illuminate\Support\Facades\Storage::disk('public')->delete($testimonial->avatar);
            $data['avatar'] = $r->file('avatar')->store('testimonials','public');
        }
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Updated!');
    }

    public function destroy(\App\Models\Testimonial $testimonial)
    {
        if ($testimonial->avatar) \Illuminate\Support\Facades\Storage::disk('public')->delete($testimonial->avatar);
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Deleted!');
    }
}


// app/Http/Controllers/Admin/TagController.php
class TagController extends Controller
{
    public function index()
    {
        $tags = \App\Models\Tag::withCount('posts')->paginate(30);
        return view('admin.tags.index', compact('tags'));
    }

    public function store(\Illuminate\Http\Request $r)
    {
        $r->validate(['name' => 'required|string|max:100|unique:tags,name']);
        \App\Models\Tag::create(['name' => $r->name, 'slug' => \Illuminate\Support\Str::slug($r->name)]);
        return redirect()->route('admin.tags.index')->with('success', 'Tag added!');
    }

    public function destroy(\App\Models\Tag $tag)
    {
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Tag deleted!');
    }
}
