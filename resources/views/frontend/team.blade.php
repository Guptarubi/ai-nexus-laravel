{{-- resources/views/frontend/team.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team — AI Nexus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .card-hover { transition: transform .3s; }
        .card-hover:hover { transform: translateY(-4px); }
    </style>
</head>
<body>
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg">
            <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center"><i class="fa-solid fa-robot text-xs"></i></div>
            AI<span class="text-indigo-400">Nexus</span>
        </a>
        <div class="hidden md:flex gap-6 text-sm text-slate-300">
            <a href="{{ route('services') }}" class="hover:text-white">Services</a>
            <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-white">About</a>
            <a href="{{ route('team') }}" class="text-indigo-400">Team</a>
            <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">The People</p>
            <h1 class="text-4xl font-bold text-white">Meet Our <span class="gradient-text">Expert Team</span></h1>
            <p class="mt-3 text-slate-400 max-w-xl mx-auto">World-class AI researchers, engineers, and strategists dedicated to building intelligent solutions.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($members as $member)
            <div class="card-hover bg-slate-900 border border-white/5 rounded-2xl p-6 text-center group hover:border-indigo-500/20">
                <div class="w-20 h-20 mx-auto rounded-2xl overflow-hidden mb-4 border-2 border-white/5 group-hover:border-indigo-500/30 transition">
                    @if($member->photo)
                    <img src="{{ Storage::url($member->photo) }}" class="w-full h-full object-cover" alt="{{ $member->name }}">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-indigo-600/30 to-violet-600/30 flex items-center justify-center text-2xl font-bold text-indigo-300">
                        {{ strtoupper(substr($member->name,0,1)) }}
                    </div>
                    @endif
                </div>
                <h3 class="font-semibold text-white">{{ $member->name }}</h3>
                <p class="text-sm text-indigo-400 mt-1">{{ $member->role }}</p>
                @if($member->bio)
                <p class="text-xs text-slate-500 mt-3 leading-relaxed">{{ Str::limit($member->bio, 100) }}</p>
                @endif
                <div class="flex justify-center gap-3 mt-4 text-slate-500">
                    @if($member->linkedin)<a href="{{ $member->linkedin }}" target="_blank" class="hover:text-indigo-400 transition"><i class="fa-brands fa-linkedin text-sm"></i></a>@endif
                    @if($member->twitter)<a href="{{ $member->twitter }}" target="_blank" class="hover:text-sky-400 transition"><i class="fa-brands fa-twitter text-sm"></i></a>@endif
                    @if($member->github)<a href="{{ $member->github }}" target="_blank" class="hover:text-white transition"><i class="fa-brands fa-github text-sm"></i></a>@endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Join CTA --}}
        <div class="mt-16 text-center bg-slate-900 border border-white/5 rounded-2xl p-10">
            <h2 class="text-2xl font-bold text-white mb-3">Join Our Team</h2>
            <p class="text-slate-400 mb-6 max-w-md mx-auto">We're always looking for passionate AI researchers and engineers. Come build the future with us.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-medium transition">
                <i class="fa-solid fa-briefcase"></i> View Open Positions
            </a>
        </div>
    </div>
</main>

<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. <a href="{{ route('home') }}" class="hover:text-slate-400 ml-1">Home</a>
</footer>
</body>
</html>
