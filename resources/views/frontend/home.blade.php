@extends('layouts.frontend')

@section('title', 'BeritaNasional - Berita Terkini & Terpercaya Indonesia')
@section('meta_description', 'Portal berita terkini, terpercaya dan independen. Berita nasional, internasional, politik, ekonomi, olahraga dan teknologi terbaru.')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- HERO: Featured Articles --}}
    @if($featuredArticles->isNotEmpty())
    <section class="mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Main Featured --}}
            @if($featuredArticles->first())
            @php $main = $featuredArticles->first(); @endphp
            <div class="lg:col-span-2">
                <a href="{{ route('article.show', $main->slug) }}" class="article-card group block relative rounded-xl overflow-hidden shadow-lg h-[380px]">
                    <div class="absolute inset-0 overflow-hidden">
                        <img src="{{ $main->thumbnail_url }}" alt="{{ $main->title }}"
                             class="article-thumb w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <span class="inline-block text-xs font-bold px-2.5 py-1 rounded mb-3 text-white"
                              style="background-color: {{ $main->category->color }}">
                            {{ $main->category->name }}
                        </span>
                        <h2 class="text-white text-xl md:text-2xl font-bold font-heading leading-snug mb-2 group-hover:text-blue-200 transition">
                            {{ $main->title }}
                        </h2>
                        <div class="flex items-center gap-3 text-gray-300 text-xs">
                            <span>{{ $main->formatted_published_at }}</span>
                            <span>·</span>
                            <span>{{ number_format($main->views) }} dibaca</span>
                        </div>
                    </div>
                </a>
            </div>
            @endif

            {{-- Side Featured --}}
            <div class="space-y-3">
                @foreach($featuredArticles->skip(1)->take(4) as $article)
                <a href="{{ route('article.show', $article->slug) }}" class="article-card group flex gap-3 bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition p-3">
                    <div class="w-24 h-20 flex-shrink-0 rounded-lg overflow-hidden">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                             class="article-thumb w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-semibold" style="color: {{ $article->category->color }}">
                            {{ $article->category->name }}
                        </span>
                        <h3 class="text-sm font-bold text-gray-800 leading-snug mt-0.5 line-clamp-2 group-hover:text-primary transition">
                            {{ $article->title }}
                        </h3>
                        <span class="text-xs text-gray-400 mt-1 block">{{ $article->published_at?->diffForHumans() }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- MAIN CONTENT + SIDEBAR --}}
    <div class="flex gap-7">
        <div class="flex-1 min-w-0">

            {{-- Latest News --}}
            <section class="mb-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold font-heading text-gray-800 border-l-4 border-primary pl-3">Berita Terbaru</h2>
                </div>

                {{-- Top 3 big cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                    @foreach($latestArticles->take(3) as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="article-card group block bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="h-44 overflow-hidden">
                            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                 class="article-thumb w-full h-full object-cover">
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-bold px-2 py-0.5 rounded text-white inline-block mb-2"
                                  style="background-color: {{ $article->category->color }}">
                                {{ $article->category->name }}
                            </span>
                            <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-3 group-hover:text-primary transition">
                                {{ $article->title }}
                            </h3>
                            <div class="flex items-center gap-2 mt-3 text-xs text-gray-400">
                                <span>{{ $article->published_at?->diffForHumans() }}</span>
                                <span>·</span>
                                <span>{{ $article->reading_time }} menit baca</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>

                {{-- List articles --}}
                <div class="space-y-3">
                    @foreach($latestArticles->skip(3) as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="article-card group flex gap-4 bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-28 h-20 flex-shrink-0 rounded-lg overflow-hidden">
                            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                 class="article-thumb w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="text-xs font-semibold" style="color: {{ $article->category->color }}">
                                {{ $article->category->name }}
                            </span>
                            <h3 class="font-bold text-gray-800 text-sm leading-snug mt-1 line-clamp-2 group-hover:text-primary transition">
                                {{ $article->title }}
                            </h3>
                            @if($article->excerpt)
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $article->excerpt }}</p>
                            @endif
                            <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                                <span>{{ $article->user->name }}</span>
                                <span>·</span>
                                <span>{{ $article->published_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>

            {{-- Category Sections --}}
            @foreach($categories->take(4) as $category)
            @if(isset($categoryArticles[$category->id]) && $categoryArticles[$category->id]->isNotEmpty())
            <section class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold font-heading text-gray-800 border-l-4 pl-3" style="border-color: {{ $category->color }}">
                        {{ $category->name }}
                    </h2>
                    <a href="{{ route('category.show', $category->slug) }}"
                       class="text-xs font-semibold hover:underline"
                       style="color: {{ $category->color }}">
                        Lihat Semua →
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($categoryArticles[$category->id] as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="article-card group block bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="h-32 overflow-hidden">
                            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                 class="article-thumb w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <h3 class="font-bold text-gray-800 text-xs leading-snug line-clamp-3 group-hover:text-primary transition">
                                {{ $article->title }}
                            </h3>
                            <span class="text-xs text-gray-400 mt-1.5 block">{{ $article->published_at?->diffForHumans() }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif
            @endforeach

        </div>

        {{-- SIDEBAR --}}
        <aside class="hidden lg:block w-72 flex-shrink-0 space-y-6">

            {{-- Popular --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/></svg>
                    Berita Terpopuler
                </h3>
                <div class="space-y-3">
                    @foreach($popularArticles as $i => $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="group flex gap-3 items-start">
                        <span class="text-2xl font-bold text-gray-100 leading-none w-6 flex-shrink-0 mt-0.5 font-heading">{{ $i + 1 }}</span>
                        <div class="min-w-0">
                            <h4 class="text-sm font-semibold text-gray-700 leading-snug line-clamp-2 group-hover:text-primary transition">
                                {{ $article->title }}
                            </h4>
                            <div class="flex items-center gap-2 mt-1 text-xs text-gray-400">
                                <span style="color: {{ $article->category->color }}">{{ $article->category->name }}</span>
                                <span>·</span>
                                <span>{{ number_format($article->views) }}x</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Categories --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100">Kategori</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="text-xs font-semibold px-3 py-1.5 rounded-full text-white transition hover:opacity-80"
                       style="background-color: {{ $cat->color }}">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>

        </aside>
    </div>
</div>
@endsection
