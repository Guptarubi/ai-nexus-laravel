<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Subscriber;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);
        Contact::create($data);
        return back()->with('success', 'Your message has been sent!');
    }

    public function subscribe(Request $r)
    {
        $r->validate(['email' => 'required|email|unique:subscribers,email']);
        Subscriber::create(['email' => $r->email]);
        return back()->with('subscribed', 'Thank you for subscribing!');
    }
}