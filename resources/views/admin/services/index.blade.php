{{-- ═══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/services/index.blade.php      --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title','Services')
@section('page-title','AI Services')
@section('content')
<div class="py-6">
<div class="bg-white rounded-xl shadow-sm border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-500">{{ $services->total() }} services</p>
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm transition">
            <i class="fa-solid fa-plus"></i> Add Service
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Service</th>
                    <th class="px-4 py-3 text-left">Icon</th>
                    <th class="px-4 py-3 text-center">Featured</th>
                    <th class="px-4 py-3 text-center">Active</th>
                    <th class="px-4 py-3 text-center">Order</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($services as $service)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:{{ $service->color }}20">
                                <i class="{{ $service->icon ?? 'fa-solid fa-microchip' }} text-sm" style="color:{{ $service->color }}"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $service->title }}</p>
                                <p class="text-xs text-slate-400 truncate max-w-xs">{{ Str::limit($service->short_description, 60) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-400 text-xs font-mono">{{ $service->icon }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($service->is_featured) <span class="text-amber-500"><i class="fa-solid fa-star"></i></span>
                        @else <span class="text-slate-200">—</span> @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="w-2 h-2 rounded-full inline-block {{ $service->is_active ? 'bg-green-500' : 'bg-slate-300' }}"></span>
                    </td>
                    <td class="px-4 py-3 text-center text-slate-400">{{ $service->sort_order }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-500 hover:text-indigo-700"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $services->links() }}</div>
    @endif
</div>
</div>
@endsection


{{-- ═══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/services/create.blade.php      --}}
{{-- (also used for edit with $service variable)           --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title', isset($service) ? 'Edit Service' : 'Add Service')
@section('page-title', isset($service) ? 'Edit Service' : 'Add Service')
@section('content')
<div class="py-6 max-w-2xl">
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if(isset($service)) @method('PUT') @endif

        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Short Description <span class="text-red-500">*</span></label>
                <textarea name="short_description" rows="3" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('short_description', $service->short_description ?? '') }}</textarea>
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Full Description</label>
                <textarea name="description" rows="6" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">{{ old('description', $service->description ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">FontAwesome Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon', $service->icon ?? '') }}" placeholder="fa-solid fa-brain" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <p class="text-xs text-slate-400 mt-1">Find icons at <a href="https://fontawesome.com/icons" target="_blank" class="text-indigo-500">fontawesome.com</a></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Accent Color</label>
                <div class="flex gap-2">
                    <input type="color" name="color" value="{{ old('color', $service->color ?? '#6366f1') }}" class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer">
                    <input type="text" id="color-text" value="{{ old('color', $service->color ?? '#6366f1') }}" class="flex-1 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 font-mono">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Service Image</label>
                <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500">
                @if(isset($service) && $service->image)
                <img src="{{ Storage::url($service->image) }}" class="h-12 mt-2 rounded">
                @endif
            </div>
            <div class="col-span-2 flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded text-indigo-600">
                    Active
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured ?? false) ? 'checked' : '' }} class="rounded text-indigo-600">
                    Featured
                </label>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium transition">
                {{ isset($service) ? 'Update Service' : 'Create Service' }}
            </button>
            <a href="{{ route('admin.services.index') }}" class="px-6 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm transition">Cancel</a>
        </div>
    </form>
</div>
</div>
@endsection


{{-- ═══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/contacts/index.blade.php        --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title','Contact Messages')
@section('page-title','Contact Messages')
@section('content')
<div class="py-6">
<div class="bg-white rounded-xl shadow-sm border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100">
        <p class="text-sm text-slate-500">{{ $contacts->total() }} total messages</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">From</th>
                    <th class="px-4 py-3 text-left">Subject</th>
                    <th class="px-4 py-3 text-left">Message</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($contacts as $contact)
                <tr class="hover:bg-slate-50 {{ !$contact->is_read ? 'font-semibold' : '' }}">
                    <td class="px-6 py-3">
                        <p class="text-slate-800">{{ $contact->name }}</p>
                        <p class="text-xs text-slate-400">{{ $contact->email }}</p>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ Str::limit($contact->subject ?? '—', 30) }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ Str::limit($contact->message, 50) }}</td>
                    <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">{{ $contact->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($contact->is_read)
                            <span class="text-xs px-2 py-1 bg-slate-100 text-slate-500 rounded-full">Read</span>
                        @else
                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded-full">New</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="text-indigo-500 hover:text-indigo-700 text-xs px-2 py-1 bg-indigo-50 rounded-lg">View</a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $contacts->links() }}</div>
    @endif
</div>
</div>
@endsection
