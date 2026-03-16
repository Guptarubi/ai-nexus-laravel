{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- resources/views/frontend/services.blade.php               --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services — AI Nexus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .card-hover { transition: transform .3s, box-shadow .3s; }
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
            <a href="{{ route('services') }}" class="text-indigo-400">Services</a>
            <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-white">About</a>
            <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">What We Offer</p>
            <h1 class="text-4xl font-bold text-white">Our AI <span class="gradient-text">Services</span></h1>
            <p class="mt-3 text-slate-400 max-w-xl mx-auto">Enterprise-grade artificial intelligence solutions designed for your industry.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <div class="card-hover bg-slate-900 border border-white/5 rounded-2xl p-7 group hover:border-indigo-500/30">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-5" style="background:{{ $service->color }}20">
                    <i class="{{ $service->icon ?? 'fa-solid fa-microchip' }} text-2xl" style="color:{{ $service->color }}"></i>
                </div>
                <h3 class="font-semibold text-white text-xl mb-3">{{ $service->title }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-5">{{ $service->short_description }}</p>
                @if($service->description)
                <div class="text-slate-500 text-sm leading-relaxed prose-sm">
                    {!! Str::limit(strip_tags($service->description), 180) !!}
                </div>
                @endif
                <div class="mt-5 pt-4 border-t border-white/5">
                    <a href="{{ route('contact') }}" class="text-sm font-medium flex items-center gap-1 group-hover:translate-x-1 transition-transform" style="color:{{ $service->color }}">
                        Get Started <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CTA Section --}}
        <div class="mt-16 bg-gradient-to-r from-indigo-600/20 to-violet-600/20 border border-indigo-500/20 rounded-2xl p-10 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Need a Custom AI Solution?</h2>
            <p class="text-slate-400 mb-6">We tailor AI solutions to your specific business needs. Let's discuss your project.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-medium transition-all hover:shadow-lg hover:shadow-indigo-500/25">
                <i class="fa-solid fa-comments"></i> Talk to Our Team
            </a>
        </div>
    </div>
</main>

<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. <a href="{{ route('home') }}" class="hover:text-slate-400 ml-1">Home</a>
</footer>
</body>
</html>
