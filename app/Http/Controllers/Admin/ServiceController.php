<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index() { return view('admin.services.index', ['services' => Service::orderBy('sort_order')->paginate(15)]); }
    public function create() { return view('admin.services.create'); }
    public function store(Request $r) {
        $data = $r->validate(['title'=>'required|string','short_description'=>'required|string','description'=>'nullable|string','icon'=>'nullable|string','image'=>'nullable|image|max:2048','color'=>'nullable|string','sort_order'=>'integer','is_active'=>'boolean','is_featured'=>'boolean']);
        $data['slug'] = Str::slug($data['title']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        $data['is_featured'] = $r->has('is_featured') ? 1 : 0;
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('services','public');
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success','Service created!');
    }
    public function edit(Service $service) { return view('admin.services.edit', compact('service')); }
    public function update(Request $r, Service $service) {
        $data = $r->validate(['title'=>'required|string','short_description'=>'required|string','description'=>'nullable|string','icon'=>'nullable|string','image'=>'nullable|image|max:2048','color'=>'nullable|string','sort_order'=>'integer','is_active'=>'boolean','is_featured'=>'boolean']);
        $data['slug'] = Str::slug($data['title']);
        $data['is_active'] = $r->has('is_active') ? 1 : 0;
        $data['is_featured'] = $r->has('is_featured') ? 1 : 0;
        if ($r->hasFile('image')) { if($service->image) Storage::disk('public')->delete($service->image); $data['image'] = $r->file('image')->store('services','public'); }
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success','Updated!');
    }
    public function destroy(Service $service) { if($service->image) Storage::disk('public')->delete($service->image); $service->delete(); return redirect()->route('admin.services.index')->with('success','Deleted!'); }
}