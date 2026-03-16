<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\Service;
use App\Models\BlogPost;
use App\Models\TeamMember;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $hero = HeroSection::where('is_active', true)->first();
        $services = Service::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $featured_posts = BlogPost::published()->featured()->with('category')->take(3)->get();
        $latest_posts = BlogPost::published()->with('category')->latest('published_at')->take(6)->get();
        $team = TeamMember::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.home', compact('hero', 'services', 'featured_posts', 'latest_posts', 'team', 'testimonials'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->paginate(12);
        return view('frontend.services', compact('services'));
    }

    public function team()
    {
        $members = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.team', compact('members'));
    }

    public function about()
    {
        $team = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.about', compact('team'));
    }
}