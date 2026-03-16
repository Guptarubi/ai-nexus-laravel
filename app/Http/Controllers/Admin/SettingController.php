<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index() { $settings = Setting::pluck('value','key'); return view('admin.settings.index', compact('settings')); }
    public function update(Request $r) {
        $keys = ['site_name','site_tagline','site_email','site_phone','site_address','facebook','twitter','linkedin','instagram','youtube','seo_title','seo_description','seo_keywords','google_analytics'];
        foreach ($keys as $key) Setting::set($key, $r->input($key));
        if ($r->hasFile('site_logo')) { $path = $r->file('site_logo')->store('settings','public'); Setting::set('site_logo',$path); }
        return redirect()->route('admin.settings.index')->with('success','Settings saved!');
    }
}