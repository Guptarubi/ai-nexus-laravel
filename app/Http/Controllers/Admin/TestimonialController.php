<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index() { return view('admin.testimonials.index', ['testimonials' => Testimonial::orderBy('sort_order')->paginate(20)]); }
    public function create() { return view('admin.testimonials.create'); }
    public function store(Request $r) {
        $data = $r->validate(['name'=>'required|string','company'=>'nullable|string','role'=>'nullable|string','content'=>'required|string','avatar'=>'nullable|image|max:2048','rating'=>'integer|min:1|max:5','sort_order'=>'integer']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        if ($r->hasFile('avatar')) $data['avatar'] = $r->file('avatar')->store('testimonials','public');
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success','Added!');
    }
    public function edit(Testimonial $testimonial) { return view('admin.testimonials.edit', compact('testimonial')); }
    public function update(Request $r, Testimonial $testimonial) {
        $data = $r->validate(['name'=>'required|string','company'=>'nullable|string','role'=>'nullable|string','content'=>'required|string','avatar'=>'nullable|image|max:2048','rating'=>'integer|min:1|max:5','sort_order'=>'integer']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        if ($r->hasFile('avatar')) { if($testimonial->avatar) Storage::disk('public')->delete($testimonial->avatar); $data['avatar'] = $r->file('avatar')->store('testimonials','public'); }
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success','Updated!');
    }
    public function destroy(Testimonial $testimonial) { if($testimonial->avatar) Storage::disk('public')->delete($testimonial->avatar); $testimonial->delete(); return redirect()->route('admin.testimonials.index')->with('success','Deleted!'); }
}