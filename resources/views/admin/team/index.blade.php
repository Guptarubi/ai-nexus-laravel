@extends('admin.layouts.app')
@section('title','Team Members')
@section('page-title','Team Members')

@section('content')
<div class="py-6">
<div class="bg-white rounded-xl shadow-sm border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
        <p class="text-sm text-slate-500">{{ $members->total() }} members</p>
        <a href="{{ route('admin.team.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm transition">
            <i class="fa-solid fa-user-plus"></i> Add Member
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Member</th>
                    <th class="px-4 py-3 text-left">Role</th>
                    <th class="px-4 py-3 text-left">Social</th>
                    <th class="px-4 py-3 text-center">Order</th>
                    <th class="px-4 py-3 text-center">Active</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($members as $member)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($member->photo)
                                <img src="{{ Storage::url($member->photo) }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-600 font-bold">
                                    {{ strtoupper(substr($member->name,0,1)) }}
                                </div>
                            @endif
                            <p class="font-medium text-slate-800">{{ $member->name }}</p>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $member->role }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2 text-slate-400">
                            @if($member->linkedin)<a href="{{ $member->linkedin }}" target="_blank" class="hover:text-blue-500"><i class="fa-brands fa-linkedin text-sm"></i></a>@endif
                            @if($member->twitter)<a href="{{ $member->twitter }}" target="_blank" class="hover:text-sky-500"><i class="fa-brands fa-twitter text-sm"></i></a>@endif
                            @if($member->github)<a href="{{ $member->github }}" target="_blank" class="hover:text-slate-800"><i class="fa-brands fa-github text-sm"></i></a>@endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center text-slate-400">{{ $member->sort_order }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="w-2 h-2 rounded-full inline-block {{ $member->is_active ? 'bg-green-500' : 'bg-slate-300' }}"></span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.team.edit', $member) }}" class="text-indigo-500 hover:text-indigo-700"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No team members yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $members->links() }}</div>
    @endif
</div>
</div>
@endsection
