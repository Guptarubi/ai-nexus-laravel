<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — AI Nexus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg">
            <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center">
                <i class="fa-solid fa-robot text-xs"></i>
            </div>
            AI<span class="text-indigo-400">Nexus</span>
        </a>
        <div class="hidden md:flex gap-6 text-sm text-slate-300">
            <a href="{{ route('services') }}" class="hover:text-white">Services</a>
            <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
            <a href="{{ route('about') }}" class="text-indigo-400">About</a>
            <a href="{{ route('team') }}" class="hover:text-white">Team</a>
            <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-16">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">Who We Are</p>
            <h1 class="text-4xl font-bold text-white">About <span class="gradient-text">AI Nexus</span></h1>
            <p class="mt-3 text-slate-400 max-w-2xl mx-auto">
                We are a team of passionate AI researchers, engineers, and strategists building intelligent solutions for modern businesses.
            </p>
        </div>

        {{-- Mission --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            @foreach([
                ['icon'=>'fa-bullseye','color'=>'#6366f1','title'=>'Our Mission','desc'=>'To democratize artificial intelligence and make it accessible to businesses of all sizes.'],
                ['icon'=>'fa-eye','color'=>'#8b5cf6','title'=>'Our Vision','desc'=>'A world where AI empowers every organization to achieve more, faster and smarter.'],
                ['icon'=>'fa-heart','color'=>'#06b6d4','title'=>'Our Values','desc'=>'Transparency, innovation, and human-centered design are at the core of everything we build.'],
            ] as $item)
            <div class="bg-slate-900 border border-white/5 rounded-2xl p-7 text-center">
                <div class="w-14 h-14 mx-auto rounded-xl flex items-center justify-center mb-4" style="background:{{ $item['color'] }}20">
                    <i class="fa-solid {{ $item['icon'] }} text-2xl" style="color:{{ $item['color'] }}"></i>
                </div>
                <h3 class="font-semibold text-white text-lg mb-2">{{ $item['title'] }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Stats --}}
        <div class="bg-gradient-to-r from-indigo-600/20 to-violet-600/20 border border-indigo-500/20 rounded-2xl p-10 mb-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach([['500+','AI Projects'],['50+','Team Members'],['99.9%','Uptime'],['10K+','Happy Clients']] as $s)
                <div>
                    <p class="text-3xl font-bold text-white">{{ $s[0] }}</p>
                    <p class="text-slate-400 text-sm mt-1">{{ $s[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Team --}}
        @if($team->count())
        <div>
            <h2 class="text-2xl font-bold text-white text-center mb-8">Meet Our <span class="gradient-text">Leadership</span></h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($team as $member)
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5 text-center">
                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden mb-3">
                        @if($member->photo)
                        <img src="{{ Storage::url($member->photo) }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full bg-indigo-600/20 flex items-center justify-center text-xl font-bold text-indigo-300">
                            {{ strtoupper(substr($member->name,0,1)) }}
                        </div>
                        @endif
                    </div>
                    <p class="font-semibold text-white text-sm">{{ $member->name }}</p>
                    <p class="text-xs text-indigo-400 mt-0.5">{{ $member->role }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</main>

<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. <a href="{{ route('home') }}" class="hover:text-slate-400 ml-1">Home</a>
</footer>

</body>
</html>