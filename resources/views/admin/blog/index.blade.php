{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/blog/index.blade.php               --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title','Blog Posts')
@section('page-title','Blog Posts')

@section('content')
<div class="py-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <p class="text-sm text-slate-500">{{ $posts->total() }} posts total</p>
            <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm transition">
                <i class="fa-solid fa-plus"></i> New Post
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Post</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Views</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($posts as $post)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if($post->featured_image)
                                    <img src="{{ Storage::url($post->featured_image) }}" class="w-12 h-8 rounded object-cover flex-shrink-0">
                                @else
                                    <div class="w-12 h-8 bg-slate-100 rounded flex-shrink-0"></div>
                                @endif
                                <div>
                                    <p class="font-medium text-slate-800 line-clamp-1">{{ $post->title }}</p>
                                    @if($post->is_featured)<span class="text-xs text-amber-500"><i class="fa-solid fa-star"></i> Featured</span>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $post->category->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ number_format($post->views) }}</td>
                        <td class="px-4 py-3 text-slate-400 text-xs">{{ $post->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.blog.edit', $post) }}" class="text-indigo-500 hover:text-indigo-700"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No blog posts yet. <a href="{{ route('admin.blog.create') }}" class="text-indigo-600 hover:underline">Create one</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/blog/create.blade.php               --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- @extends('admin.layouts.app')
@section('title','New Blog Post')
@section('page-title','New Blog Post')

@section('content')
<div class="py-6 max-w-4xl">
    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Excerpt</label>
                        <textarea name="excerpt" rows="3" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">{{ old('excerpt') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Content <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="20" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">{{ old('content') }}</textarea>
                    </div>
                </div>
                <!-- SEO -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <h3 class="font-medium text-slate-700">SEO Settings</h3>
                    <input type="text" name="seo_title" placeholder="SEO Title" value="{{ old('seo_title') }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    <textarea name="seo_description" placeholder="Meta Description" rows="2" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">{{ old('seo_description') }}</textarea>
                    <input type="text" name="seo_keywords" placeholder="Keywords (comma separated)" value="{{ old('seo_keywords') }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <!-- Sidebar -->
            <div class="space-y-4">
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Category <span class="text-red-500">*</span></label>
                        <select name="blog_category_id" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('blog_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tags</label>
                        <div class="space-y-1 max-h-36 overflow-y-auto">
                            @foreach($tags as $tag)
                            <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="rounded">
                                {{ $tag->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="rounded">
                        Featured Post
                    </label>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Featured Image</label>
                        <input type="file" name="featured_image" accept="image/*" class="w-full text-sm text-slate-500">
                    </div>
                    <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                        Save Post
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script src="https://cdn.tiny.cloud/1/YOUR_TINYMCE_KEY/tinymce/7/tinymce.min.js"></script>
<script>
tinymce.init({
    selector: '#content', height: 500, menubar: false,
    plugins: 'image link lists code table media',
    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter | bullist numlist | link image media | code',
    images_upload_url: '{{ route("admin.upload.image") }}',
    images_upload_credentials: true,
});
</script>
@endpush
--}}
