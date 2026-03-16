@extends('admin.layouts.app')
@section('title', isset($team) ? 'Edit Member' : 'Add Team Member')
@section('page-title', isset($team) ? 'Edit Team Member' : 'Add Team Member')

@section('content')
<div class="py-6 max-w-xl">
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <form action="{{ isset($team) ? route('admin.team.update', $team) : route('admin.team.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if(isset($team)) @method('PUT') @endif

        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $team->name ?? '') }}" required
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Job Title / Role <span class="text-red-500">*</span></label>
                <input type="text" name="role" value="{{ old('role', $team->role ?? '') }}" required
                    placeholder="e.g. Chief AI Officer"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Bio</label>
                <textarea name="bio" rows="4" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('bio', $team->bio ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">LinkedIn URL</label>
                <input type="url" name="linkedin" value="{{ old('linkedin', $team->linkedin ?? '') }}" placeholder="https://linkedin.com/in/..."
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Twitter / X URL</label>
                <input type="url" name="twitter" value="{{ old('twitter', $team->twitter ?? '') }}" placeholder="https://twitter.com/..."
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">GitHub URL</label>
                <input type="url" name="github" value="{{ old('github', $team->github ?? '') }}" placeholder="https://github.com/..."
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $team->sort_order ?? 0) }}" min="0"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Photo</label>
                @if(isset($team) && $team->photo)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ Storage::url($team->photo) }}" class="w-16 h-16 rounded-xl object-cover">
                    <p class="text-xs text-slate-400">Current photo. Upload new to replace.</p>
                </div>
                @endif
                <input type="file" name="photo" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $team->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-indigo-600">
                    Show on website
                </label>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium transition">
                {{ isset($team) ? 'Update Member' : 'Add Member' }}
            </button>
            <a href="{{ route('admin.team.index') }}" class="px-6 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm transition">Cancel</a>
        </div>
    </form>
</div>
</div>
@endsection
