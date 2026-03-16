{{-- resources/views/frontend/blog/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog — AI Nexus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3,h4 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .card-hover { transition: transform 0.3s, box-shadow 0.3s; }
        .card-hover:hover { transform: translateY(-3px); }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg">
            <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center"><i class="fa-solid fa-robot text-xs"></i></div>
            AI<span class="text-indigo-400">Nexus</span>
        </a>
        <div class="hidden md:flex gap-6 text-sm text-slate-300">
            <a href="{{ route('services') }}" class="hover:text-white">Services</a>
            <a href="{{ route('blog.index') }}" class="text-indigo-400">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-white">About</a>
            <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-16">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">Insights & Tutorials</p>
            <h1 class="text-4xl font-bold text-white">AI <span class="gradient-text">Blog</span></h1>
            <p class="mt-3 text-slate-400 max-w-xl mx-auto">Stay updated with the latest in artificial intelligence, machine learning, and tech.</p>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('blog.index') }}" class="max-w-lg mx-auto mb-12">
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..." class="flex-1 bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>

        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Posts --}}
            <div class="flex-1">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($posts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="card-hover bg-slate-900 border border-white/5 rounded-2xl overflow-hidden group block">
                        @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="w-full h-44 bg-gradient-to-br from-indigo-600/20 to-violet-600/20 flex items-center justify-center">
                            <i class="fa-solid fa-newspaper text-4xl text-indigo-400/30"></i>
                        </div>
                        @endif
                        <div class="p-5">
                            @if($post->category)
                            <span class="text-xs px-2 py-1 rounded-full" style="background:{{ $post->category->color }}20;color:{{ $post->category->color }}">{{ $post->category->name }}</span>
                            @endif
                            <h2 class="font-semibold text-white mt-3 mb-2 group-hover:text-indigo-300 transition line-clamp-2">{{ $post->title }}</h2>
                            <p class="text-slate-400 text-sm line-clamp-2">{{ $post->excerpt }}</p>
                            <div class="flex items-center justify-between mt-4 text-xs text-slate-500">
                                <span>{{ $post->published_at?->format('M d, Y') }}</span>
                                <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($post->views) }}</span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-2 text-center py-16 text-slate-400">
                        <i class="fa-solid fa-newspaper text-4xl mb-4 block text-slate-600"></i>
                        @if(request('search'))
                            No posts found for "{{ request('search') }}"
                        @else
                            No blog posts published yet.
                        @endif
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($posts->hasPages())
                <div class="mt-8">{{ $posts->appends(request()->query())->links() }}</div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="lg:w-72 space-y-6">
                {{-- Categories --}}
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <h3 class="font-semibold text-white mb-4">Categories</h3>
                    <ul class="space-y-2">
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('blog.category', $cat->slug) }}" class="flex items-center justify-between text-sm text-slate-400 hover:text-white transition group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full" style="background:{{ $cat->color }}"></span>
                                    {{ $cat->name }}
                                </span>
                                <span class="text-xs bg-slate-800 px-2 py-0.5 rounded-full">{{ $cat->posts_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Tags --}}
                @if($tags->count())
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <h3 class="font-semibold text-white mb-4">Popular Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                        <a href="{{ route('blog.tag', $tag->slug) }}" class="text-xs px-3 py-1.5 bg-slate-800 hover:bg-indigo-600/20 hover:text-indigo-300 rounded-full text-slate-400 transition border border-white/5">
                            #{{ $tag->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>
    </div>
</main>

{{-- Footer --}}
<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. All rights reserved. |
    <a href="{{ route('home') }}" class="hover:text-slate-400 transition ml-1">Home</a>
</footer>

</body>
</html>
