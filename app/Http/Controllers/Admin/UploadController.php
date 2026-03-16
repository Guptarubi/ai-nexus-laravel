<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $r) {
        $r->validate(['file'=>'required|image|max:5120']);
        $path = $r->file('file')->store('uploads','public');
        return response()->json(['location' => \Storage::disk('public')->url($path)]);
    }
}