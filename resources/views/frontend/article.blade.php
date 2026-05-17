@extends('layouts.frontend')

@section('title', $article->meta_title ?? $article->title . ' - BeritaNasional')
@section('meta_description', $article->meta_description ?? $article->excerpt)
@section('og_type', 'article')
@section('og_title', $article->title)
@section('og_description', $article->excerpt)
@section('og_image', $article->thumbnail_url)

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex gap-7">
        {{-- Article Content --}}
        <article class="flex-1 min-w-0">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-gray-400 mb-4">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="{{ route('category.show', $article->category->slug) }}" class="hover:text-primary" style="color: {{ $article->category->color }}">{{ $article->category->name }}</a>
                <span>/</span>
                <span class="text-gray-600 truncate">{{ Str::limit($article->title, 50) }}</span>
            </nav>

            {{-- Category Badge --}}
            <div class="mb-3">
                <a href="{{ route('category.show', $article->category->slug) }}"
                   class="inline-block text-xs font-bold px-3 py-1 rounded-full text-white"
                   style="background-color: {{ $article->category->color }}">
                    {{ $article->category->name }}
                </a>
                @if($article->is_breaking)
                <span class="inline-block text-xs font-bold px-3 py-1 rounded-full bg-red-600 text-white ml-2">🔴 BREAKING</span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-2xl md:text-3xl font-bold font-heading text-gray-900 leading-tight mb-4">
                {{ $article->title }}
            </h1>

            {{-- Meta --}}
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-5 pb-5 border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <img src="{{ $article->user->avatar_url }}" alt="{{ $article->user->name }}" class="w-6 h-6 rounded-full">
                    <span class="font-medium text-gray-700">{{ $article->user->name }}</span>
                </div>
                <span>{{ $article->formatted_published_at }}</span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    {{ number_format($article->views) }}
                </span>
                <span>{{ $article->reading_time }} menit baca</span>
            </div>

            {{-- Thumbnail --}}
            @if($article->thumbnail)
            <figure class="mb-6">
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                     class="w-full rounded-xl object-cover max-h-[460px]">
                @if($article->thumbnail_caption)
                <figcaption class="text-xs text-gray-400 mt-2 text-center italic">{{ $article->thumbnail_caption }}</figcaption>
                @endif
            </figure>
            @endif

            {{-- Excerpt --}}
            @if($article->excerpt)
            <div class="bg-blue-50 border-l-4 border-primary p-4 rounded-r-lg mb-5 text-gray-700 text-sm font-medium leading-relaxed">
                {{ $article->excerpt }}
            </div>
            @endif

            {{-- Content --}}
            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed text-base article-content mb-8"
                 style="font-family: 'Source Sans 3', sans-serif;">
                {!! $article->content !!}
            </div>

            {{-- Source --}}
            @if($article->source)
            <div class="text-sm text-gray-400 mb-5 pb-5 border-b border-gray-200">
                Sumber:
                @if($article->source_url)
                <a href="{{ $article->source_url }}" target="_blank" class="text-primary hover:underline">{{ $article->source }}</a>
                @else
                {{ $article->source }}
                @endif
            </div>
            @endif

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
            <div class="mb-6">
                <span class="text-sm font-semibold text-gray-600 mr-2">Tags:</span>
                @foreach($article->tags as $tag)
                <a href="{{ route('tag.show', $tag->slug) }}"
                   class="inline-block text-xs px-3 py-1 bg-gray-100 hover:bg-primary hover:text-white text-gray-600 rounded-full mr-1 mb-1 transition">
                    #{{ $tag->name }}
                </a>
                @endforeach
            </div>
            @endif

            {{-- Share --}}
            <div class="bg-gray-50 rounded-xl p-5 mb-8">
                <p class="text-sm font-bold text-gray-700 mb-3">Bagikan Berita Ini:</p>
                <div class="flex flex-wrap gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                       target="_blank"
                       class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                       target="_blank"
                       class="flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                        X / Twitter
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}"
                       target="_blank"
                       class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                        WhatsApp
                    </a>
                    <button onclick="copyLink()" class="flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition">
                        Salin Link
                    </button>
                </div>
            </div>

            {{-- Related Articles --}}
            @if($relatedArticles->isNotEmpty())
            <section>
                <h3 class="text-lg font-bold font-heading text-gray-800 border-l-4 border-primary pl-3 mb-4">
                    Berita Terkait
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedArticles as $rel)
                    <a href="{{ route('article.show', $rel->slug) }}" class="article-card group block bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="h-28 overflow-hidden">
                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" class="article-thumb w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <h4 class="text-xs font-bold text-gray-700 leading-snug line-clamp-3 group-hover:text-primary transition">{{ $rel->title }}</h4>
                            <span class="text-xs text-gray-400 mt-1 block">{{ $rel->published_at?->diffForHumans() }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif
        </article>

        {{-- Sidebar --}}
        <aside class="hidden lg:block w-72 flex-shrink-0 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100">Berita Terpopuler</h3>
                <div class="space-y-3">
                    @foreach($popularArticles as $i => $pop)
                    <a href="{{ route('article.show', $pop->slug) }}" class="group flex gap-3 items-start">
                        <span class="text-2xl font-bold text-gray-100 leading-none w-6 flex-shrink-0 font-heading">{{ $i+1 }}</span>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 line-clamp-2 group-hover:text-primary transition">{{ $pop->title }}</h4>
                            <span class="text-xs text-gray-400">{{ $pop->published_at?->diffForHumans() }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100">Kategori</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="text-xs font-semibold px-3 py-1.5 rounded-full text-white hover:opacity-80 transition"
                       style="background-color: {{ $cat->color }}">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>

<style>
.article-content p { margin-bottom: 1rem; }
.article-content h2 { font-size: 1.35rem; font-weight: 700; margin: 1.5rem 0 0.75rem; font-family: 'Playfair Display', serif; }
.article-content h3 { font-size: 1.1rem; font-weight: 700; margin: 1.25rem 0 0.5rem; }
.article-content ul, .article-content ol { margin: 0.75rem 0 0.75rem 1.5rem; }
.article-content li { margin-bottom: 0.35rem; }
.article-content blockquote { border-left: 4px solid #1d4ed8; padding: 0.5rem 1rem; background: #eff6ff; margin: 1rem 0; border-radius: 0 0.5rem 0.5rem 0; font-style: italic; }
.article-content img { border-radius: 0.75rem; margin: 1rem 0; max-width: 100%; }
.article-content a { color: #1d4ed8; text-decoration: underline; }
</style>
@push('scripts')
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert('Link berhasil disalin!');
    });
}
</script>
@endpush
@endsection
