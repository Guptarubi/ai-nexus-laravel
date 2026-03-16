{{-- resources/views/admin/hero/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Hero Sections')
@section('page-title','Hero Sections')
@section('content')
<div class="py-6">
<div class="bg-white rounded-xl shadow-sm border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
        <p class="text-sm text-slate-500">{{ count($heroes) }} hero section(s)</p>
        <a href="{{ route('admin.hero.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm transition">
            <i class="fa-solid fa-plus"></i> Add Hero
        </a>
    </div>
    <div class="divide-y divide-slate-50">
        @forelse($heroes as $hero)
        <div class="px-6 py-4 flex items-center gap-4">
            @if($hero->image)
            <img src="{{ Storage::url($hero->image) }}" class="w-20 h-12 object-cover rounded-lg flex-shrink-0">
            @else
            <div class="w-20 h-12 bg-gradient-to-br from-indigo-600/20 to-violet-600/20 rounded-lg flex-shrink-0 flex items-center justify-center">
                <i class="fa-solid fa-star text-indigo-400"></i>
            </div>
            @endif
            <div class="flex-1 min-w-0">
                @if($hero->badge_text)
                <p class="text-xs text-indigo-400 mb-0.5">{{ $hero->badge_text }}</p>
                @endif
                <p class="font-semibold text-slate-800 truncate">{{ $hero->headline }} <span class="text-indigo-500">{{ $hero->headline_highlight }}</span></p>
                <p class="text-xs text-slate-400 truncate mt-0.5">{{ Str::limit($hero->subheadline, 80) }}</p>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <span class="text-xs px-2 py-1 rounded-full {{ $hero->is_active ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                    {{ $hero->is_active ? 'Active' : 'Hidden' }}
                </span>
                <a href="{{ route('admin.hero.edit', $hero) }}" class="text-indigo-500 hover:text-indigo-700"><i class="fa-solid fa-pen"></i></a>
                <form action="{{ route('admin.hero.destroy', $hero) }}" method="POST" onsubmit="return confirm('Delete hero?')">
                    @csrf @method('DELETE')
                    <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
        @empty
        <p class="px-6 py-8 text-center text-slate-400">No hero sections yet. <a href="{{ route('admin.hero.create') }}" class="text-indigo-500">Create one →</a></p>
        @endforelse
    </div>
</div>
</div>
@endsection


{{-- resources/views/admin/hero/create.blade.php --}}
@extends('admin.layouts.app')
@section('title', isset($hero) ? 'Edit Hero' : 'New Hero Section')
@section('page-title', isset($hero) ? 'Edit Hero Section' : 'New Hero Section')
@section('content')
<div class="py-6 max-w-2xl">
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <form action="{{ isset($hero) ? route('admin.hero.update', $hero) : route('admin.hero.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if(isset($hero)) @method('PUT') @endif

        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Badge Text <span class="text-slate-400 font-normal">(optional top pill)</span></label>
                <input type="text" name="badge_text" value="{{ old('badge_text', $hero->badge_text ?? '') }}"
                    placeholder="🚀 Now Powering 10,000+ Businesses"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Main Headline <span class="text-red-500">*</span></label>
                <input type="text" name="headline" value="{{ old('headline', $hero->headline ?? '') }}" required
                    placeholder="Intelligent AI Solutions"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 font-semibold">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Highlighted Word/Phrase <span class="text-slate-400 font-normal">(shown in gradient color)</span></label>
                <input type="text" name="headline_highlight" value="{{ old('headline_highlight', $hero->headline_highlight ?? '') }}"
                    placeholder="For Tomorrow's World"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Subheadline</label>
                <textarea name="subheadline" rows="3" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('subheadline', $hero->subheadline ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Primary CTA Text <span class="text-red-500">*</span></label>
                <input type="text" name="cta_primary_text" value="{{ old('cta_primary_text', $hero->cta_primary_text ?? 'Get Started') }}" required
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Primary CTA URL <span class="text-red-500">*</span></label>
                <input type="text" name="cta_primary_url" value="{{ old('cta_primary_url', $hero->cta_primary_url ?? '/contact') }}" required
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Secondary CTA Text</label>
                <input type="text" name="cta_secondary_text" value="{{ old('cta_secondary_text', $hero->cta_secondary_text ?? '') }}"
                    placeholder="Watch Demo"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Secondary CTA URL</label>
                <input type="text" name="cta_secondary_url" value="{{ old('cta_secondary_url', $hero->cta_secondary_url ?? '') }}"
                    placeholder="#demo"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Hero Image</label>
                @if(isset($hero) && $hero->image)
                <img src="{{ Storage::url($hero->image) }}" class="h-28 rounded-xl mb-2 object-cover">
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700">
            </div>
            <div class="col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $hero->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-indigo-600">
                    Active (visible on website)
                </label>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium transition">
                {{ isset($hero) ? 'Update Hero' : 'Create Hero' }}
            </button>
            <a href="{{ route('admin.hero.index') }}" class="px-6 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm transition">Cancel</a>
        </div>
    </form>
</div>
</div>
@endsection


{{-- resources/views/admin/subscribers/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Subscribers')
@section('page-title','Newsletter Subscribers')
@section('content')
<div class="py-6">
<div class="bg-white rounded-xl shadow-sm border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100">
        <p class="text-sm text-slate-500">{{ $subscribers->total() }} subscribers</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-left">Subscribed</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($subscribers as $sub)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 text-slate-400">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 text-slate-700 font-medium">{{ $sub->email }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-xs px-2 py-1 rounded-full {{ $sub->is_active ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                            {{ $sub->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-400 text-xs">{{ $sub->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="POST" onsubmit="return confirm('Remove subscriber?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 text-xs"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($subscribers->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $subscribers->links() }}</div>
    @endif
</div>
</div>
@endsection
