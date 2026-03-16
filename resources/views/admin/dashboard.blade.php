@extends('admin.layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')
<div class="py-6 space-y-6">

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label'=>'Published Posts',  'value'=>$stats['published_posts'],  'icon'=>'fa-newspaper',  'color'=>'bg-blue-500',   'total'=>$stats['total_posts'].' total'],
            ['label'=>'Services',          'value'=>$stats['total_services'],   'icon'=>'fa-microchip',  'color'=>'bg-indigo-500', 'total'=>'active'],
            ['label'=>'Team Members',      'value'=>$stats['total_team'],       'icon'=>'fa-users',      'color'=>'bg-violet-500', 'total'=>'staff'],
            ['label'=>'Subscribers',       'value'=>$stats['subscribers'],      'icon'=>'fa-bell',       'color'=>'bg-pink-500',   'total'=>'email list'],
            ['label'=>'Total Contacts',    'value'=>$stats['total_contacts'],   'icon'=>'fa-envelope',   'color'=>'bg-emerald-500','total'=>$stats['unread_contacts'].' unread'],
            ['label'=>'Testimonials',      'value'=>$stats['total_testimonials'],'icon'=>'fa-quote-left','color'=>'bg-amber-500',  'total'=>'reviews'],
        ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg {{ $card['color'] }} bg-opacity-10 flex items-center justify-center">
                    <i class="fa-solid {{ $card['icon'] }} {{ str_replace('bg-','text-',$card['color']) }}"></i>
                </div>
                <span class="text-xs text-slate-400">{{ $card['total'] }}</span>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $card['value'] }}</p>
            <p class="text-sm text-slate-500 mt-0.5">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Posts --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800">Recent Blog Posts</h3>
                <a href="{{ route('admin.blog.index') }}" class="text-sm text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($recent_posts as $post)
                <div class="px-6 py-3 flex items-center gap-3">
                    @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-image text-slate-300"></i>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $post->title }}</p>
                        <p class="text-xs text-slate-400">{{ $post->category->name ?? '—' }} · {{ $post->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ ucfirst($post->status) }}
                    </span>
                </div>
                @empty
                <p class="px-6 py-4 text-sm text-slate-400">No posts yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Contacts --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800">Recent Contacts</h3>
                <a href="{{ route('admin.contacts.index') }}" class="text-sm text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($recent_contacts as $contact)
                <div class="px-6 py-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-sm font-bold text-indigo-600">{{ strtoupper(substr($contact->name,0,1)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 {{ !$contact->is_read ? 'font-bold' : '' }}">{{ $contact->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $contact->subject ?? $contact->message }}</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $contact->created_at->diffForHumans() }}</span>
                </div>
                @empty
                <p class="px-6 py-4 text-sm text-slate-400">No messages yet.</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm transition">
                <i class="fa-solid fa-plus"></i> New Blog Post
            </a>
            <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-violet-600 text-white rounded-lg hover:bg-violet-700 text-sm transition">
                <i class="fa-solid fa-plus"></i> Add Service
            </a>
            <a href="{{ route('admin.team.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm transition">
                <i class="fa-solid fa-user-plus"></i> Add Team Member
            </a>
            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 text-sm transition">
                <i class="fa-solid fa-gear"></i> Site Settings
            </a>
        </div>
    </div>

</div>
@endsection
