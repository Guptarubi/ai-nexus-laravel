{{-- resources/views/frontend/contact.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us — AI Nexus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #030712; color: #e2e8f0; }
        h1,h2,h3 { font-family: 'Space Grotesk', sans-serif; }
        .gradient-text { background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .input { @apply w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition; }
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
            <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-white">About</a>
            <a href="{{ route('contact') }}" class="text-indigo-400">Contact</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-14">
            <p class="text-indigo-400 text-sm font-medium tracking-widest uppercase mb-3">Get In Touch</p>
            <h1 class="text-4xl font-bold text-white">Let's Build Something <span class="gradient-text">Amazing</span></h1>
            <p class="mt-3 text-slate-400 max-w-xl mx-auto">Have a project in mind? Reach out and our team will get back to you within 24 hours.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

            {{-- Info Cards --}}
            <div class="lg:col-span-2 space-y-4">

                @foreach([
                    ['icon'=>'fa-envelope','color'=>'#6366f1','label'=>'Email Us','value'=> \App\Models\Setting::get('site_email','hello@ainexus.com')],
                    ['icon'=>'fa-phone','color'=>'#10b981','label'=>'Call Us','value'=> \App\Models\Setting::get('site_phone','+1 (555) 000-0000')],
                    ['icon'=>'fa-location-dot','color'=>'#f59e0b','label'=>'Visit Us','value'=> \App\Models\Setting::get('site_address','123 Silicon Valley, CA')],
                ] as $info)
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0" style="background:{{ $info['color'] }}20">
                        <i class="fa-solid {{ $info['icon'] }}" style="color:{{ $info['color'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-0.5">{{ $info['label'] }}</p>
                        <p class="text-sm text-white font-medium">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach

                {{-- Social Links --}}
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 mb-3">Follow Us</p>
                    <div class="flex gap-3">
                        @if($t = \App\Models\Setting::get('twitter'))
                        <a href="{{ $t }}" target="_blank" class="w-9 h-9 bg-sky-500/10 hover:bg-sky-500/20 rounded-lg flex items-center justify-center text-sky-400 transition border border-sky-500/10">
                            <i class="fa-brands fa-twitter text-sm"></i>
                        </a>
                        @endif
                        @if($l = \App\Models\Setting::get('linkedin'))
                        <a href="{{ $l }}" target="_blank" class="w-9 h-9 bg-blue-600/10 hover:bg-blue-600/20 rounded-lg flex items-center justify-center text-blue-400 transition border border-blue-500/10">
                            <i class="fa-brands fa-linkedin text-sm"></i>
                        </a>
                        @endif
                        @if($g = \App\Models\Setting::get('github'))
                        <a href="{{ $g }}" target="_blank" class="w-9 h-9 bg-white/5 hover:bg-white/10 rounded-lg flex items-center justify-center text-slate-300 transition border border-white/5">
                            <i class="fa-brands fa-github text-sm"></i>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Working Hours --}}
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 mb-3">Working Hours</p>
                    <div class="space-y-1.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Monday – Friday</span>
                            <span class="text-white">9:00 AM – 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Saturday</span>
                            <span class="text-white">10:00 AM – 4:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Sunday</span>
                            <span class="text-slate-500">Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3">
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-8">

                    @if(session('success'))
                    <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-5 py-4 rounded-xl mb-6 flex items-start gap-3">
                        <i class="fa-solid fa-check-circle mt-0.5"></i>
                        <div>
                            <p class="font-medium">Message Sent!</p>
                            <p class="text-sm mt-0.5 text-green-300">{{ session('success') }}</p>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Full Name <span class="text-red-400">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Smith"
                                    class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition @error('name') border-red-500 @enderror">
                                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Email <span class="text-red-400">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@company.com"
                                    class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition @error('email') border-red-500 @enderror">
                                @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 555 000 0000"
                                    class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Subject</label>
                                <select name="subject" class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                    <option value="">Select a topic...</option>
                                    <option>General Inquiry</option>
                                    <option>Machine Learning Project</option>
                                    <option>NLP Solution</option>
                                    <option>Computer Vision</option>
                                    <option>AI Consulting</option>
                                    <option>Partnership</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Message <span class="text-red-400">*</span></label>
                            <textarea name="message" required rows="6" placeholder="Tell us about your project or question..."
                                class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-medium transition-all hover:shadow-lg hover:shadow-indigo-500/25 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>

<footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
    © {{ date('Y') }} AI Nexus. All rights reserved.
</footer>

</body>
</html>
