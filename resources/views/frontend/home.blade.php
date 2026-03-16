<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\Setting::get('seo_title', 'AI Nexus — Future of Artificial Intelligence') }}</title>
    <meta name="description" content="{{ \App\Models\Setting::get('seo_description', 'We build intelligent AI solutions for modern businesses.') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1,h2,h3,h4,h5 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6,#06b6d4); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .hero-bg { background: radial-gradient(ellipse at 60% 0%, rgba(99,102,241,0.15) 0%, transparent 60%), radial-gradient(ellipse at 0% 100%, rgba(6,182,212,0.1) 0%, transparent 50%), #030712; }
        .grid-pattern { background-image: linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px); background-size: 60px 60px; }
        .card-hover { transition: transform 0.3s, box-shadow 0.3s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        .float { animation: float 6s ease-in-out infinite; }
        @keyframes pulse-ring { 0%{opacity:1;transform:scale(1)} 100%{opacity:0;transform:scale(2.5)} }
    </style>
</head>
<body class="bg-slate-950 text-white">

{{-- ── NAVBAR ─────────────────────────────────────────────────── --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
        <a href="/" class="flex items-center gap-2 font-bold text-lg">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                <i class="fa-solid fa-robot text-sm"></i>
            </div>
            <span>AI<span class="text-indigo-400">Nexus</span></span>
        </a>
        <div class="hidden md:flex items-center gap-8 text-sm text-slate-300">
            <a href="{{ route('services') }}" class="hover:text-white transition">Services</a>
            <a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-white transition">About</a>
            <a href="{{ route('team') }}" class="hover:text-white transition">Team</a>
            <a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a>
        </div>
        <a href="{{ route('contact') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-sm rounded-lg transition font-medium">
            Get Started
        </a>
    </div>
</nav>

{{-- ── HERO ────────────────────────────────────────────────────── --}}
<section class="hero-bg grid-pattern min-h-screen flex items-center pt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        @if($hero)
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                @if($hero->badge_text)
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 text-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                    {{ $hero->badge_text }}
                </div>
                @endif
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-white">
                    {{ $hero->headline }}
                    @if($hero->headline_highlight)
                    <span class="gradient-text block">{{ $hero->headline_highlight }}</span>
                    @endif
                </h1>
                @if($hero->subheadline)
                <p class="text-lg text-slate-400 max-w-lg leading-relaxed">{{ $hero->subheadline }}</p>
                @endif
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ $hero->cta_primary_url }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-medium transition-all hover:shadow-lg hover:shadow-indigo-500/25">
                        {{ $hero->cta_primary_text }}
                    </a>
                    @if($hero->cta_secondary_text)
                    <a href="{{ $hero->cta_secondary_url }}" class="px-6 py-3 border border-white/10 hover:border-white/30 rounded-xl font-medium transition-all hover:bg-white/5">
                        {{ $hero->cta_secondary_text }} →
                    </a>
                    @endif
                </div>
            </div>
            <div class="relative hidden lg:block">
                <div class="float relative z-10">
                    @if($hero->image)
                    <img src="{{ Storage::url($hero->image) }}" class="w-full rounded-2xl shadow-2xl" alt="AI">
                    @else
                    {{-- Default AI illustration --}}
                    <div class="w-full h-80 bg-gradient-to-br from-indigo-600/20 to-cyan-600/20 rounded-2xl border border-indigo-500/20 flex items-center justify-center">
                        <div class="text-center space-y-4">
                            <div class="w-24 h-24 mx-auto rounded-full bg-indigo-600/30 flex items-center justify-center">
                                <i class="fa-solid fa-brain text-indigo-400 text-4xl"></i>
                            </div>
                            <p class="text-indigo-300 font-medium">AI Intelligence Engine</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="absolute -top-4 -right-4 w-72 h-72 bg-indigo-600/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-8 -left-8 w-48 h-48 bg-cyan-600/10 rounded-full blur-2xl"></div>
            </div>
        </div>
        @endif

        {{-- Stats bar --}}
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6 pt-8 border-t border-white/5">
            @foreach([['500+','AI Models Deployed'],['99.9%','Uptime Guarantee'],['50ms','Average Response'],['10K+','Happy Clients']] as $stat)
            <div class="text-center">
                <p class="text-2xl font-bold text-white">{{ $stat[0] }}</p>
                <p class="text-sm text-slate-400 mt-1">{{ $stat[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── SERVICES ────────────────────────────────────────────────── --}}
@if($services->count())
<section class="py-24 bg-slate-950" id="services">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">What We Do</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white">AI Services That <span class="gradient-text">Transform Business</span></h2>
            <p class="mt-4 text-slate-400 max-w-2xl mx-auto">End-to-end artificial intelligence solutions tailored to accelerate your growth.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <div class="card-hover bg-slate-900 border border-white/5 rounded-2xl p-6 group hover:border-indigo-500/30">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background-color: {{ $service->color }}20;">
                    <i class="{{ $service->icon ?? 'fa-solid fa-microchip' }} text-xl" style="color:{{ $service->color }};"></i>
                </div>
                <h3 class="font-semibold text-white text-lg mb-2">{{ $service->title }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $service->short_description }}</p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color:{{ $service->color }}">
                    Learn more <i class="fa-solid fa-arrow-right ml-2 text-xs group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-white/10 hover:border-indigo-500/40 rounded-xl text-sm transition hover:bg-indigo-500/5">
                View All Services <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ── BLOG ────────────────────────────────────────────────────── --}}
@if($latest_posts->count())
<section class="py-24 bg-[#030712]" id="blog">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">Insights</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white">Latest from Our <span class="gradient-text">Blog</span></h2>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden md:inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition">
                View all posts <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latest_posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="card-hover bg-slate-900 border border-white/5 rounded-2xl overflow-hidden group">
                @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $post->title }}">
                @else
                <div class="w-full h-44 bg-gradient-to-br from-indigo-600/20 to-violet-600/20 flex items-center justify-center">
                    <i class="fa-solid fa-newspaper text-4xl text-indigo-400/40"></i>
                </div>
                @endif
                <div class="p-5">
                    @if($post->category)
                    <span class="text-xs font-medium px-2 py-1 rounded-full" style="background:{{ $post->category->color ?? '#6366f1' }}20; color:{{ $post->category->color ?? '#818cf8' }}">
                        {{ $post->category->name }}
                    </span>
                    @endif
                    <h3 class="font-semibold text-white mt-3 mb-2 group-hover:text-indigo-300 transition line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-slate-400 text-sm line-clamp-2">{{ $post->excerpt }}</p>
                    <p class="text-xs text-slate-500 mt-4">{{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── TEAM ────────────────────────────────────────────────────── --}}
@if($team->count())
<section class="py-24 bg-slate-950" id="team">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">People</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white">Meet the <span class="gradient-text">Team</span></h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($team as $member)
            <div class="text-center group">
                <div class="w-24 h-24 mx-auto rounded-2xl overflow-hidden mb-4 border-2 border-white/5 group-hover:border-indigo-500/40 transition">
                    @if($member->photo)
                    <img src="{{ Storage::url($member->photo) }}" class="w-full h-full object-cover" alt="{{ $member->name }}">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-indigo-600/30 to-violet-600/30 flex items-center justify-center text-2xl font-bold text-indigo-300">
                        {{ strtoupper(substr($member->name,0,1)) }}
                    </div>
                    @endif
                </div>
                <h4 class="font-semibold text-white">{{ $member->name }}</h4>
                <p class="text-sm text-indigo-400 mt-0.5">{{ $member->role }}</p>
                <div class="flex justify-center gap-3 mt-3 text-slate-500">
                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="hover:text-indigo-400 transition"><i class="fa-brands fa-linkedin text-sm"></i></a>@endif
                    @if($member->twitter)<a href="{{ $member->twitter }}" class="hover:text-sky-400 transition"><i class="fa-brands fa-twitter text-sm"></i></a>@endif
                    @if($member->github)<a href="{{ $member->github }}" class="hover:text-white transition"><i class="fa-brands fa-github text-sm"></i></a>@endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── TESTIMONIALS ────────────────────────────────────────────── --}}
@if($testimonials->count())
<section class="py-24 bg-[#030712]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">Reviews</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white">What Our <span class="gradient-text">Clients Say</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
                <div class="flex mb-4">
                    @for($i=0;$i<$t->rating;$i++)<i class="fa-solid fa-star text-amber-400 text-sm"></i>@endfor
                </div>
                <p class="text-slate-300 text-sm leading-relaxed">"{{ $t->content }}"</p>
                <div class="flex items-center gap-3 mt-5">
                    @if($t->avatar)
                    <img src="{{ Storage::url($t->avatar) }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                    <div class="w-10 h-10 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-300 font-bold">
                        {{ strtoupper(substr($t->name,0,1)) }}
                    </div>
                    @endif
                    <div>
                        <p class="font-medium text-white text-sm">{{ $t->name }}</p>
                        <p class="text-xs text-slate-400">{{ $t->role }}{{ $t->company ? ', '.$t->company : '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── NEWSLETTER ──────────────────────────────────────────────── --}}
<section class="py-20 bg-gradient-to-r from-indigo-900/40 to-violet-900/40 border-y border-white/5">
    <div class="max-w-2xl mx-auto text-center px-4">
        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3">Stay Ahead with AI Insights</h2>
        <p class="text-slate-400 mb-8">Weekly newsletter on AI trends, tutorials, and industry news.</p>
        @if(session('subscribed'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl mb-4">
            🎉 {{ session('subscribed') }}
        </div>
        @endif
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-3 max-w-md mx-auto">
            @csrf
            <input type="email" name="email" placeholder="your@email.com" required class="flex-1 bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-white placeholder-slate-500">
            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">Subscribe</button>
        </form>
    </div>
</section>

{{-- ── FOOTER ──────────────────────────────────────────────────── --}}
<footer class="bg-slate-950 border-t border-white/5 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2 font-bold text-lg mb-3">
                    <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-robot text-xs"></i>
                    </div>
                    <span>AI<span class="text-indigo-400">Nexus</span></span>
                </div>
                <p class="text-slate-400 text-sm">Building the future with artificial intelligence.</p>
            </div>
            <div>
                <h5 class="text-white font-medium mb-3 text-sm">Company</h5>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About</a></li>
                    <li><a href="{{ route('team') }}" class="hover:text-white transition">Team</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-medium mb-3 text-sm">Services</h5>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('services') }}" class="hover:text-white transition">All Services</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Get Quote</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-medium mb-3 text-sm">Contact</h5>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>{{ \App\Models\Setting::get('site_email','hello@ainexus.com') }}</li>
                    <li>{{ \App\Models\Setting::get('site_phone','+1 555 000 0000') }}</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between items-center gap-3">
            <p class="text-xs text-slate-500">© {{ date('Y') }} {{ \App\Models\Setting::get('site_name','AI Nexus') }}. All rights reserved.</p>
            <div class="flex gap-4 text-slate-500">
                @if($s = \App\Models\Setting::get('twitter'))<a href="{{ $s }}" class="hover:text-sky-400 transition"><i class="fa-brands fa-twitter"></i></a>@endif
                @if($s = \App\Models\Setting::get('linkedin'))<a href="{{ $s }}" class="hover:text-blue-400 transition"><i class="fa-brands fa-linkedin"></i></a>@endif
                @if($s = \App\Models\Setting::get('github'))<a href="{{ $s }}" class="hover:text-white transition"><i class="fa-brands fa-github"></i></a>@endif
            </div>
        </div>
    </div>
</footer>

</body>
</html>
