{{-- resources/views/admin/contacts/show.blade.php --}}
@extends('admin.layouts.app')
@section('title','View Message')
@section('page-title','Contact Message')
@section('content')
<div class="py-6 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">
                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800">{{ $contact->name }}</h2>
                    <p class="text-sm text-slate-400">{{ $contact->email }}</p>
                </div>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="text-sm text-indigo-500 hover:underline">← Back</a>
        </div>

        <div class="space-y-4 text-sm">
            @if($contact->phone)
            <div class="flex gap-3">
                <span class="text-slate-400 w-20 flex-shrink-0">Phone:</span>
                <span class="text-slate-700">{{ $contact->phone }}</span>
            </div>
            @endif
            @if($contact->subject)
            <div class="flex gap-3">
                <span class="text-slate-400 w-20 flex-shrink-0">Subject:</span>
                <span class="text-slate-700 font-medium">{{ $contact->subject }}</span>
            </div>
            @endif
            <div class="flex gap-3">
                <span class="text-slate-400 w-20 flex-shrink-0">Received:</span>
                <span class="text-slate-700">{{ $contact->created_at->format('M d, Y · h:i A') }}</span>
            </div>
            <div class="mt-4 bg-slate-50 rounded-xl p-5 border border-slate-100">
                <p class="text-xs text-slate-400 mb-3 uppercase tracking-wide font-medium">Message</p>
                <p class="text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</p>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="mailto:{{ $contact->email }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium transition">
                <i class="fa-solid fa-reply"></i> Reply via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button class="inline-flex items-center gap-2 px-5 py-2.5 border border-red-200 text-red-500 rounded-xl hover:bg-red-50 text-sm transition">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection


{{-- resources/views/admin/categories/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Blog Categories')
@section('page-title','Blog Categories')
@section('content')
<div class="py-6">
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 max-w-4xl">

    {{-- List --}}
    <div class="lg:col-span-3">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-100">
            <p class="text-sm font-medium text-slate-700">All Categories</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Category</th>
                    <th class="px-4 py-3 text-center">Posts</th>
                    <th class="px-4 py-3 text-center">Active</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($categories as $cat)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full flex-shrink-0" style="background:{{ $cat->color }}"></span>
                            <span class="font-medium text-slate-800">{{ $cat->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center text-slate-500">{{ $cat->posts_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="w-2 h-2 rounded-full inline-block {{ $cat->is_active ? 'bg-green-500' : 'bg-slate-300' }}"></span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-indigo-500 hover:text-indigo-700"><i class="fa-solid fa-pen text-xs"></i></a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash text-xs"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-6 text-center text-slate-400">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $categories->links() }}</div>
        @endif
    </div>
    </div>

    {{-- Add Form --}}
    <div class="lg:col-span-2">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
        <h3 class="font-semibold text-slate-700 text-sm mb-4">Add New Category</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required value="{{ old('name') }}"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Color</label>
                <input type="color" name="color" value="{{ old('color', '#6366f1') }}" class="w-full h-10 rounded-lg border border-slate-200 cursor-pointer">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded text-indigo-600">
                Active
            </label>
            <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                Add Category
            </button>
        </form>
    </div>
    </div>

</div>
</div>
@endsection
