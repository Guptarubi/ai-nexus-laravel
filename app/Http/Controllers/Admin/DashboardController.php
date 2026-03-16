<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Contact;
use App\Models\Subscriber;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_posts'        => BlogPost::count(),
            'published_posts'    => BlogPost::where('status', 'published')->count(),
            'total_services'     => Service::count(),
            'total_team'         => TeamMember::count(),
            'total_contacts'     => Contact::count(),
            'unread_contacts'    => Contact::where('is_read', false)->count(),
            'subscribers'        => Subscriber::where('is_active', true)->count(),
            'total_testimonials' => Testimonial::count(),
        ];
        $recent_posts    = BlogPost::with('category')->latest()->take(5)->get();
        $recent_contacts = Contact::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recent_posts', 'recent_contacts'));
    }
}