{{-- resources/views/frontend/blog/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->seo_title ?? $post->title }} — AI Nexus</title>
    <meta name="description" content="{{ $post->seo_description ?? $post->excerpt }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3,h4 { font-family: 'Space Grotesk', sans-serif; }
        .prose h2 { font-size: 1.5rem; font-weight: 700; color: #fff; margin: 2rem 0 1rem; }
        .prose h3 { font-size: 1.2rem; font-weight: 600; color: #e2e8f0; margin: 1.5rem 0 0.75rem; }
        .prose p  { color: #94a3b8; line-height: 1.8; margin-bottom: 1.25rem; }
        .prose ul { list-style: disc; padding-left: 1.5rem; color: #94a3b8; margin-bottom: 1rem; }
        .prose ol { list-style: decimal; padding-left: 1.5rem; color: #94a3b8; margin-bottom: 1rem; }
        .prose li { margin-bottom: 0.4rem; }
        .prose code { background: #1e293b; color: #818cf8; padding: 0.1rem 0.4rem; border-radius: 4px; font-size: 0.9em; }
        .prose pre  { background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 1.25rem; overflow-x: auto; margin-bottom: 1.5rem; }
        .prose pre code { background: none; color: #e2e8f0; padding: 0; }
        .prose blockquote { border-left: 3px solid #6366f1; padding-left: 1rem; color: #64748b; font-style: italic; margin: 1.5rem 0; }
        .prose a { color: #818cf8; text-decoration: underline; }
        .prose img { border-radius: 12px; margin: 1.5rem 0; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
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
        <div class="flex flex-col lg:flex-row gap-10">

            {{-- Article --}}
            <article class="flex-1 min-w-0">

                {{-- Breadcrumb --}}
                <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
                    <a href="{{ route('blog.index') }}" class="hover:text-indigo-400 transition">Blog</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    @if($post->category)
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-indigo-400 transition">{{ $post->category->name }}</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    @endif
                    <span class="text-slate-400 truncate">{{ Str::limit($post->title, 40) }}</span>
                </nav>

                {{-- Category badge --}}
                @if($post->category)
                <a href="{{ route('blog.category', $post->category->slug) }}"
                   class="inline-block text-xs px-3 py-1 rounded-full mb-4 font-medium"
                   style="background:{{ $post->category->color }}20; color:{{ $post->category->color }}">
                    {{ $post->category->name }}
                </a>
                @endif

                {{-- Title --}}
                <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight mb-4">{{ $post->title }}</h1>

                {{-- Meta --}}
                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-400 mb-8 pb-6 border-b border-white/5">
                    <span class="flex items-center gap-1.5">
                        <div class="w-7 h-7 rounded-full bg-indigo-600/20 flex items-center justify-center text-xs font-bold text-indigo-300">
                            {{ strtoupper(substr($post->author->name ?? 'A', 0, 1)) }}
                        </div>
                        {{ $post->author->name ?? 'AI Nexus Team' }}
                    </span>
                    <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar"></i> {{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</span>
                    <span class="flex items-center gap-1.5"><i class="fa-regular fa-eye"></i> {{ number_format($post->views) }} views</span>
                    <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i> {{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min read</span>
                </div>

                {{-- Featured Image --}}
                @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full rounded-2xl mb-8 object-cover max-h-96">
                @endif

                {{-- Content --}}
                <div class="prose max-w-none">
                    {!! $post->content !!}
                </div>

                {{-- Tags --}}
                @if($post->tags->count())
                <div class="mt-8 pt-6 border-t border-white/5">
                    <p class="text-sm text-slate-400 mb-3">Tags:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                        <a href="{{ route('blog.tag', $tag->slug) }}" class="text-xs px-3 py-1.5 bg-slate-800 hover:bg-indigo-600/20 hover:text-indigo-300 rounded-full text-slate-400 transition border border-white/5">
                            #{{ $tag->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Share --}}
                <div class="mt-6 pt-6 border-t border-white/5">
                    <p class="text-sm text-slate-400 mb-3">Share:</p>
                    <div class="flex gap-3">
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}"
                           target="_blank" class="flex items-center gap-2 px-4 py-2 bg-sky-500/10 hover:bg-sky-500/20 text-sky-400 rounded-lg text-sm transition border border-sky-500/20">
                            <i class="fa-brands fa-twitter"></i> Twitter
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                           target="_blank" class="flex items-center gap-2 px-4 py-2 bg-blue-600/10 hover:bg-blue-600/20 text-blue-400 rounded-lg text-sm transition border border-blue-500/20">
                            <i class="fa-brands fa-linkedin"></i> LinkedIn
                        </a>
                    </div>
                </div>

            </article>

            {{-- Sidebar --}}
            <aside class="lg:w-72 space-y-6 flex-shrink-0">

                {{-- Author --}}
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <h4 class="font-semibold text-white mb-4 text-sm">About the Author</h4>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-300 font-bold text-lg">
                            {{ strtoupper(substr($post->author->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-white text-sm">{{ $post->author->name ?? 'AI Nexus Team' }}</p>
                            <p class="text-xs text-slate-400">AI Researcher</p>
                        </div>
                    </div>
                </div>

                {{-- Related Posts --}}
                @if($related->count())
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <h4 class="font-semibold text-white mb-4 text-sm">Related Posts</h4>
                    <div class="space-y-3">
                        @foreach($related as $r)
                        <a href="{{ route('blog.show', $r->slug) }}" class="group flex gap-3 items-start">
                            @if($r->featured_image)
                            <img src="{{ Storage::url($r->featured_image) }}" class="w-14 h-14 rounded-lg object-cover flex-shrink-0">
                            @else
                            <div class="w-14 h-14 rounded-lg bg-slate-800 flex-shrink-0 flex items-center justify-center">
                                <i class="fa-solid fa-image text-slate-600 text-sm"></i>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm text-white group-hover:text-indigo-300 transition line-clamp-2">{{ $r->title }}</p>
                                <p class="text-xs text-slate-500 mt-1">{{ $r->published_at?->format('M d') }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Newsletter widget --}}
                <div class="bg-gradient-to-br from-indigo-600/20 to-violet-600/20 border border-indigo-500/20 rounded-2xl p-5">
                    <h4 class="font-semibold text-white mb-2">📬 Newsletter</h4>
                    <p class="text-xs text-slate-400 mb-4">Get weekly AI insights directly to your inbox.</p>
                    @if(session('subscribed'))
                    <p class="text-green-400 text-xs">🎉 Thanks for subscribing!</p>
                    @else
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="email" name="email" required placeholder="your@email.com" class="w-full bg-slate-800 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-medium transition">Subscribe</button>
                    </form>
                    @endif
                </div>

            </aside>
        </div>
    </div>
</main>

<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. <a href="{{ route('home') }}" class="hover:text-slate-400 ml-1">Home</a> · <a href="{{ route('blog.index') }}" class="hover:text-slate-400 ml-1">Blog</a>
</footer>

</body>
</html>
