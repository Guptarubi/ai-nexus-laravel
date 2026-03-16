@extends('admin.layouts.app')
@section('title','Site Settings')
@section('page-title','Site Settings')

@section('content')
<div class="py-6 max-w-3xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- General --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-semibold text-slate-800 mb-5 flex items-center gap-2"><i class="fa-solid fa-globe text-indigo-500"></i> General Settings</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Contact Email</label>
                    <input type="email" name="site_email" value="{{ $settings['site_email'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                    <input type="text" name="site_phone" value="{{ $settings['site_phone'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                    <input type="text" name="site_address" value="{{ $settings['site_address'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Logo</label>
                    <input type="file" name="site_logo" accept="image/*" class="w-full text-sm text-slate-500">
                    @if(!empty($settings['site_logo']))
                    <img src="{{ Storage::url($settings['site_logo']) }}" class="h-10 mt-2 rounded">
                    @endif
                </div>
            </div>
        </div>

        {{-- Social --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-semibold text-slate-800 mb-5 flex items-center gap-2"><i class="fa-solid fa-share-nodes text-indigo-500"></i> Social Media</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach(['facebook'=>'Facebook','twitter'=>'Twitter / X','linkedin'=>'LinkedIn','instagram'=>'Instagram','youtube'=>'YouTube','github'=>'GitHub'] as $key=>$label)
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">{{ $label }}</label>
                    <input type="url" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}" placeholder="https://" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                @endforeach
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-semibold text-slate-800 mb-5 flex items-center gap-2"><i class="fa-solid fa-magnifying-glass text-indigo-500"></i> SEO Settings</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Meta Title</label>
                    <input type="text" name="seo_title" value="{{ $settings['seo_title'] ?? '' }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Meta Description</label>
                    <textarea name="seo_description" rows="3" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">{{ $settings['seo_description'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keywords</label>
                    <input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] ?? '' }}" placeholder="ai, machine learning, deep learning" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Google Analytics ID</label>
                    <input type="text" name="google_analytics" value="{{ $settings['google_analytics'] ?? '' }}" placeholder="G-XXXXXXXXXX" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-medium transition-all hover:shadow-lg hover:shadow-indigo-500/20">
                <i class="fa-solid fa-floppy-disk mr-2"></i>Save Settings
            </button>
        </div>

    </form>
</div>
@endsection
