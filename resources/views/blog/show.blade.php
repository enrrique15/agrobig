@extends('layouts.public')

@section('title', $post->seo_title)
@section('meta_description', $post->seo_description)
@if ($post->meta_keywords)
    @section('meta_keywords', $post->meta_keywords)
@endif

@section('meta_extra')
    @if (! $post->is_indexable)
        <meta name="robots" content="noindex, nofollow">
    @endif
    @if ($post->og_image_url)
        <meta property="og:image" content="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->og_image_url) }}">
    @endif
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        {{-- Breadcrumb --}}
        <nav class="text-xs font-medium text-slate-500 flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition">Inicio</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-emerald-700 transition">Blog</a>
            @if ($post->category)
                <span>/</span>
                <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-emerald-700 transition">
                    {{ $post->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="text-slate-800 font-semibold truncate max-w-xs sm:max-w-md">{{ $post->title }}</span>
        </nav>

        {{-- Layout: Sidebar a la izquierda + Artículo a la derecha --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Sidebar a la izquierda --}}
            <aside class="lg:col-span-4 order-2 lg:order-1 space-y-6 lg:sticky lg:top-24">
                {{-- Buscador del blog --}}
                <div class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-earth-600 mb-3">Buscar en el blog</h2>
                    <form method="GET" action="{{ route('blog.index') }}">
                        <div class="relative">
                            <input
                                type="text"
                                name="q"
                                placeholder="Buscar artículos..."
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none"
                            >
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                            </svg>
                        </div>
                    </form>
                </div>

                {{-- Categorías del blog --}}
                @if ($categories->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-earth-600 mb-3">Categorías</h2>
                        <ul class="space-y-1">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('blog.category', $category->slug) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ $post->category_id === $category->id ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                        <span class="truncate">{{ $category->name }}</span>
                                        <span class="ml-2 text-xs px-2 py-0.5 rounded-full {{ $post->category_id === $category->id ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $category->posts_count }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Artículos recientes --}}
                @if ($recentPosts->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-earth-600 mb-4">Artículos recientes</h2>
                        <div class="space-y-4">
                            @foreach ($recentPosts as $recent)
                                <a href="{{ route('blog.show', $recent->slug) }}" class="group flex items-start gap-3">
                                    <div class="w-16 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                                        @if ($recent->featured_image)
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($recent->featured_image) }}"
                                                alt="{{ $recent->title }}"
                                                loading="lazy"
                                                class="w-full h-full object-cover group-hover:scale-105 transition"
                                            >
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 group-hover:text-emerald-700 transition line-clamp-2 leading-snug">
                                            {{ $recent->title }}
                                        </p>
                                        <span class="block text-xs text-slate-400 mt-1">
                                            {{ ($recent->published_at ?? $recent->created_at)->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- CTA Tienda --}}
                <div class="rounded-2xl bg-emerald-950 p-6 text-white shadow-md">
                    <p class="text-xs font-bold uppercase tracking-wider text-harvest-400 mb-1.5">Catálogo Agrobig</p>
                    <h3 class="font-bold text-lg" style="font-family: var(--font-display);">¿Buscas insumos para tu cultivo?</h3>
                    <p class="text-sm text-emerald-100/85 mt-1.5 leading-relaxed">
                        Explora nuestro catálogo completo de productos y consulta directamente con un asesor.
                    </p>
                    <a href="{{ route('shop.index') }}"
                       class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-500 transition">
                        Ir a la tienda &rarr;
                    </a>
                </div>
            </aside>

            {{-- Contenido del artículo --}}
            <article class="lg:col-span-8 order-1 lg:order-2 bg-white rounded-3xl border border-sand-200 shadow-xs p-6 sm:p-8 lg:p-10">
                {{-- 1. Primero el título --}}
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight" style="font-family: var(--font-display);">
                    {{ $post->title }}
                </h1>

                @if ($post->excerpt)
                    <p class="mt-3 text-base sm:text-lg text-slate-500 leading-relaxed">
                        {{ $post->excerpt }}
                    </p>
                @endif

                {{-- 2. Luego la imagen --}}
                @if ($post->featured_image)
                    <div class="mt-6 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/60">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image) }}"
                            alt="{{ $post->title }}"
                            class="w-full max-h-[480px] object-cover"
                        >
                    </div>
                @endif

                {{-- 3. Luego la categoría, el usuario y la fecha --}}
                <div class="mt-6 pb-6 border-b border-slate-100 flex flex-wrap items-center gap-x-5 gap-y-2.5 text-sm text-slate-600">
                    @if ($post->category)
                        <a href="{{ route('blog.category', $post->category->slug) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 0 1 0 2.828l-7 7a2 2 0 0 1-2.828 0l-7-7A2 2 0 0 1 3 12V7a4 4 0 0 1 4-4Z"/>
                            </svg>
                            {{ $post->category->name }}
                        </a>
                    @endif

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"/>
                        </svg>
                        <strong class="font-semibold text-slate-800">{{ $post->author?->name ?? 'Equipo Editorial' }}</strong>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                        </svg>
                        <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">
                            {{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}
                        </time>
                    </span>

                    <span class="inline-flex items-center gap-1.5 text-slate-400 text-xs">
                        &middot; {{ $post->reading_time }} min de lectura
                    </span>
                </div>

                {{-- 4. Después todo el contenido (sin comentarios) --}}
                <div class="mt-8 rich-content">
                    {!! $post->content !!}
                </div>

                {{-- Galería adicional del artículo si tiene --}}
                @if (! empty($post->gallery))
                    <div class="mt-10 pt-8 border-t border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900 mb-4" style="font-family: var(--font-display);">Galería</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($post->gallery as $galleryImage)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galleryImage) }}" target="_blank" rel="noopener noreferrer"
                                   class="block rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-50">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galleryImage) }}"
                                        alt="{{ $post->title }}"
                                        loading="lazy"
                                        class="w-full h-56 object-cover hover:scale-105 transition duration-500"
                                    >
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Etiquetas --}}
                @if (! empty($post->tags))
                    <div class="mt-10 pt-6 border-t border-slate-100 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mr-1">Etiquetas:</span>
                        @foreach ($post->tags as $tagItem)
                            <a href="{{ route('blog.index', ['tag' => $tagItem]) }}"
                               class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                #{{ $tagItem }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>
        </div>

        {{-- Artículos relacionados --}}
        @if ($relatedPosts->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-2xl font-bold text-slate-900 mb-6" style="font-family: var(--font-display);">Artículos relacionados</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedPosts as $related)
                        <article class="group bg-white rounded-2xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                            <a href="{{ route('blog.show', $related->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                                @if ($related->featured_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($related->featured_image) }}"
                                        alt="{{ $related->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    >
                                @endif
                            </a>
                            <div class="p-5 flex-1 flex flex-col">
                                <span class="text-xs text-slate-400 mb-1.5">{{ ($related->published_at ?? $related->created_at)->format('d/m/Y') }}</span>
                                <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-emerald-700 transition">
                                    <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
