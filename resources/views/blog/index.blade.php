@extends('layouts.public')

@section('title', $activeCategory ? ($activeCategory->meta_title ?: $activeCategory->name . ' - Blog') : 'Blog Técnico y Noticias')
@section('meta_description', $activeCategory?->meta_description ?: 'Artículos, guías técnicas y novedades del sector agropecuario.')

@section('content')
    {{-- Cabecera editorial --}}
    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <nav class="text-xs font-medium text-emerald-200 flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a>
                @if ($activeCategory)
                    <span>/</span>
                    <span class="text-white">{{ $activeCategory->name }}</span>
                @endif
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-harvest-300 mb-3">
                        <span class="w-8 h-0.5 bg-harvest-400 rounded-full"></span>
                        Blog &amp; Guías Técnicas
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight" style="font-family: var(--font-display);">
                        {{ $activeCategory ? $activeCategory->name : 'Conocimiento para el campo' }}
                    </h1>
                    <p class="mt-3 text-slate-300 text-sm sm:text-base leading-relaxed">
                        {{ $activeCategory?->description ?: 'Consejos prácticos, manejo de cultivos, nutrición y novedades para mejorar el rendimiento de tu producción.' }}
                    </p>
                </div>

                {{-- Buscador --}}
                <form method="GET" action="{{ $activeCategory ? route('blog.category', $activeCategory->slug) : route('blog.index') }}" class="w-full lg:w-96">
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Buscar artículos..."
                            class="w-full pl-11 pr-24 py-3 rounded-xl bg-white text-slate-900 placeholder:text-slate-400 text-sm shadow-lg focus:outline-none focus:ring-2 focus:ring-emerald-400"
                        >
                        <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                        </svg>
                        <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                            Buscar
                        </button>
                    </div>
                </form>
            </div>

            {{-- Pills de categorías --}}
            @if ($categories->isNotEmpty())
                <div class="mt-8 flex flex-wrap items-center gap-2">
                    <a href="{{ route('blog.index') }}"
                       class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ ! $activeCategory && ! $tag ? 'bg-harvest-500 text-emerald-950 shadow-sm' : 'bg-white/10 text-emerald-100 hover:bg-white/20' }}">
                        Todos
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('blog.category', $category->slug) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold transition {{ $activeCategory?->id === $category->id ? 'bg-harvest-500 text-emerald-950 shadow-sm' : 'bg-white/10 text-emerald-100 hover:bg-white/20' }}">
                            <span>{{ $category->name }}</span>
                            <span class="opacity-75">({{ $category->posts_count }})</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Etiqueta o búsqueda activa --}}
        @if ($search || $tag)
            <div class="mb-8 flex flex-wrap items-center justify-between gap-3 bg-white rounded-2xl border border-slate-200/80 px-5 py-3.5">
                <div class="text-sm text-slate-600">
                    @if ($search)
                        Resultados para: <strong class="text-slate-900">“{{ $search }}”</strong>
                    @endif
                    @if ($tag)
                        @if ($search) &middot; @endif
                        Etiqueta: <strong class="text-emerald-700">#{{ $tag }}</strong>
                    @endif
                </div>
                <a href="{{ $activeCategory ? route('blog.category', $activeCategory->slug) : route('blog.index') }}"
                   class="text-xs font-semibold text-slate-500 hover:text-emerald-700">
                    Limpiar filtros &times;
                </a>
            </div>
        @endif

        {{-- Artículo destacado --}}
        @if ($featuredPost)
            <article class="mb-12 group bg-white rounded-3xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-lg transition grid grid-cols-1 lg:grid-cols-12">
                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="lg:col-span-7 relative aspect-[16/10] lg:aspect-auto bg-slate-100 overflow-hidden">
                    @if ($featuredPost->featured_image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featuredPost->featured_image) }}"
                            alt="{{ $featuredPost->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                        >
                    @else
                        <div class="w-full h-full min-h-[260px] bg-gradient-to-br from-emerald-100 to-teal-50 flex items-center justify-center text-emerald-500">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8Z"/>
                            </svg>
                        </div>
                    @endif
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-xs">
                        Artículo destacado
                    </span>
                </a>

                <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-center">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-3">
                        @if ($featuredPost->category)
                            <a href="{{ route('blog.category', $featuredPost->category->slug) }}"
                               class="px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                                {{ $featuredPost->category->name }}
                            </a>
                        @endif
                        <span>{{ ($featuredPost->published_at ?? $featuredPost->created_at)->format('d/m/Y') }}</span>
                        <span>&middot;</span>
                        <span>{{ $featuredPost->reading_time }} min de lectura</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight group-hover:text-emerald-700 transition" style="font-family: var(--font-display);">
                        <a href="{{ route('blog.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a>
                    </h2>

                    @if ($featuredPost->excerpt)
                        <p class="mt-4 text-slate-600 text-sm sm:text-base leading-relaxed line-clamp-3">
                            {{ $featuredPost->excerpt }}
                        </p>
                    @endif

                    <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-4">
                        <span class="text-xs font-medium text-slate-500">
                            Por <strong class="text-slate-800">{{ $featuredPost->author?->name ?? 'Equipo Editorial' }}</strong>
                        </span>
                        <a href="{{ route('blog.show', $featuredPost->slug) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                            Leer artículo
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Grid de artículos --}}
        @if ($posts->isEmpty() && ! $featuredPost)
            <div class="bg-white rounded-3xl border border-slate-200/80 p-14 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Aún no hay artículos para mostrar</h3>
                <p class="text-sm text-slate-500 mt-1">Vuelve pronto o explora otras categorías del blog.</p>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center mt-5 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                    Ver todos los artículos
                </a>
            </div>
        @elseif ($posts->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($posts as $post)
                    <article class="group bg-white rounded-2xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                        <a href="{{ route('blog.show', $post->slug) }}" class="relative block aspect-[16/10] bg-slate-100 overflow-hidden">
                            @if ($post->featured_image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image) }}"
                                    alt="{{ $post->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-100 to-emerald-50 flex items-center justify-center text-emerald-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                </div>
                            @endif

                            @if ($post->category)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-emerald-800 shadow-xs backdrop-blur-xs">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                        </a>

                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center gap-2 text-xs text-slate-400 mb-2.5">
                                <span>{{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}</span>
                                <span>&middot;</span>
                                <span>{{ $post->reading_time }} min de lectura</span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition" style="font-family: var(--font-display);">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>

                            @if ($post->excerpt)
                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            @endif

                            <div class="mt-auto pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium truncate">
                                    {{ $post->author?->name ?? 'Equipo Editorial' }}
                                </span>
                                <a href="{{ route('blog.show', $post->slug) }}" class="font-semibold text-emerald-700 group-hover:translate-x-0.5 transition inline-flex items-center gap-1 shrink-0">
                                    Leer más &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
