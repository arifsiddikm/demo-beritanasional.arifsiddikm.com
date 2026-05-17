@extends('layouts.frontend')
@section('title', 'Pencarian: ' . $query . ' - BeritaNasional')
@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-xl font-bold font-heading text-gray-800 mb-2">Hasil Pencarian</h1>
    <p class="text-sm text-gray-500 mb-6">Menampilkan hasil untuk: <strong>"{{ $query }}"</strong> — {{ $articles->total() }} berita ditemukan</p>

    <form action="{{ route('search') }}" method="GET" class="mb-6">
        <div class="relative max-w-lg">
            <input type="text" name="q" value="{{ $query }}" placeholder="Cari berita..."
                class="w-full border border-gray-300 rounded-full pl-5 pr-12 py-2.5 text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </div>
    </form>

    @if($articles->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <p class="text-lg">Tidak ada berita yang ditemukan untuk "{{ $query }}".</p>
        <a href="{{ route('home') }}" class="mt-4 inline-block text-primary font-medium hover:underline">Kembali ke Beranda</a>
    </div>
    @else
    <div class="space-y-4 mb-6">
        @foreach($articles as $article)
        <a href="{{ route('article.show', $article->slug) }}" class="article-card group flex gap-4 bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition p-4">
            <div class="w-28 h-20 flex-shrink-0 rounded-lg overflow-hidden">
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="article-thumb w-full h-full object-cover">
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-xs font-semibold" style="color: {{ $article->category->color }}">{{ $article->category->name }}</span>
                <h3 class="font-bold text-gray-800 text-sm leading-snug mt-1 line-clamp-2 group-hover:text-primary transition">{{ $article->title }}</h3>
                @if($article->excerpt)<p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $article->excerpt }}</p>@endif
                <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                    <span>{{ $article->user->name }}</span>
                    <span>·</span>
                    <span>{{ $article->published_at?->diffForHumans() }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    {{ $articles->links() }}
    @endif
</div>
@endsection
