@extends('admin.layouts.app')
@section('title', isset($blog) ? 'Edit Post' : 'New Blog Post')
@section('page-title', isset($blog) ? 'Edit Post' : 'New Blog Post')

@section('content')
<div class="py-6">
    <form action="{{ isset($blog) ? route('admin.blog.update', $blog) : route('admin.blog.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($blog)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl">

            {{-- ── Main Column ────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Title & Content --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Post Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $blog->title ?? '') }}" required
                               placeholder="Enter a compelling title..."
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 font-medium text-slate-800">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Excerpt / Summary</label>
                        <textarea name="excerpt" rows="3" placeholder="Brief description for list views and SEO..."
                                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Content <span class="text-red-500">*</span></label>
                        <textarea name="content" id="blog-content" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm min-h-[400px]">{{ old('content', $blog->content ?? '') }}</textarea>
                    </div>
                </div>

                {{-- SEO Box --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <h3 class="font-semibold text-slate-700 flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-indigo-500 text-sm"></i> SEO Settings
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">SEO Title</label>
                        <input type="text" name="seo_title" value="{{ old('seo_title', $blog->seo_title ?? '') }}"
                               placeholder="Custom page title for search engines (leave blank to use post title)"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Meta Description <span class="text-xs text-slate-400">(max 160 chars)</span></label>
                        <textarea name="seo_description" rows="2" maxlength="160"
                                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('seo_description', $blog->seo_description ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Focus Keywords</label>
                        <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $blog->seo_keywords ?? '') }}"
                               placeholder="artificial intelligence, machine learning, deep learning"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    </div>
                </div>

            </div>

            {{-- ── Sidebar Column ─────────────────────────────── --}}
            <div class="space-y-5">

                {{-- Publish Settings --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <h3 class="font-semibold text-slate-700 text-sm">Publish Settings</h3>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                        <select name="status" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <option value="draft" {{ old('status', $blog->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $blog->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                        <select name="blog_category_id" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <option value="">— Select Category —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('blog_category_id', $blog->blog_category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $blog->is_featured ?? false) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-indigo-600">
                        <span class="text-sm text-slate-700">Mark as Featured</span>
                    </label>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium transition">
                            {{ isset($blog) ? 'Update Post' : 'Publish Post' }}
                        </button>
                        <a href="{{ route('admin.blog.index') }}" class="px-4 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm transition">
                            Cancel
                        </a>
                    </div>
                </div>

                {{-- Tags --}}
                @if($tags->count())
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-semibold text-slate-700 text-sm mb-3">Tags</h3>
                    <div class="space-y-1.5 max-h-40 overflow-y-auto">
                        @php $selectedTags = old('tags', isset($blog) ? $blog->tags->pluck('id')->toArray() : []); @endphp
                        @foreach($tags as $tag)
                        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer hover:text-slate-800">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                   {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-indigo-600">
                            {{ $tag->name }}
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Featured Image --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-semibold text-slate-700 text-sm mb-3">Featured Image</h3>
                    @if(isset($blog) && $blog->featured_image)
                    <img src="{{ Storage::url($blog->featured_image) }}" class="w-full h-36 object-cover rounded-lg mb-3">
                    <p class="text-xs text-slate-400 mb-2">Upload new to replace:</p>
                    @endif
                    <input type="file" name="featured_image" accept="image/*"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                    <p class="text-xs text-slate-400 mt-1.5">JPG, PNG, WebP. Max 3MB.</p>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- TinyMCE Rich Text Editor --}}
{{-- Replace YOUR_API_KEY with your TinyMCE API key from tiny.cloud (free tier available) --}}
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#blog-content',
    height: 500,
    menubar: true,
    plugins: [
        'anchor', 'autolink', 'charmap', 'codesample', 'emoticons',
        'image', 'link', 'lists', 'media', 'searchreplace', 'table',
        'visualblocks', 'wordcount', 'code', 'fullscreen', 'preview'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | code fullscreen',
    skin: 'oxide',
    content_css: 'default',
    images_upload_url: '{{ route("admin.upload.image") }}',
    images_upload_credentials: true,
    automatic_uploads: true,
    file_picker_types: 'image',
    setup: function(editor) {
        editor.on('change', function() { editor.save(); });
    }
});
</script>
@endpush
