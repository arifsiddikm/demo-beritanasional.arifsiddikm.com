@extends('layouts.frontend')
@section('title', '#' . $tag->name . ' - BeritaNasional')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
            <span class="text-white text-xs font-bold">#</span>
        </div>
        <h1 class="text-2xl font-bold font-heading text-gray-800">{{ $tag->name }}</h1>
    </div>
    @if($articles->isEmpty())
    <div class="text-center py-16 text-gray-400"><p>Belum ada berita dengan tag ini.</p></div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        @foreach($articles as $article)
        <a href="{{ route('article.show', $article->slug) }}" class="article-card group block bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="h-40 overflow-hidden">
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="article-thumb w-full h-full object-cover">
            </div>
            <div class="p-4">
                <span class="text-xs font-semibold" style="color: {{ $article->category->color }}">{{ $article->category->name }}</span>
                <h3 class="font-bold text-gray-800 text-sm leading-snug mt-1 line-clamp-2 group-hover:text-primary transition">{{ $article->title }}</h3>
                <span class="text-xs text-gray-400 mt-2 block">{{ $article->published_at?->diffForHumans() }}</span>
            </div>
        </a>
        @endforeach
    </div>
    {{ $articles->links() }}
    @endif
</div>
@endsection
