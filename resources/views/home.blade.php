@extends('layouts.public')

@section('title', 'Inicio')
@section('meta_description', $homeDescription)
@if ($homeKeywords)
@section('meta_keywords', $homeKeywords)
@endif

@section('content')
{{-- Hero principal --}}
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white">
    <div class="absolute inset-0 opacity-20 pointer-events-none"
        style="background-image: radial-gradient(circle at 20% 20%, #34d399 0%, transparent 45%), radial-gradient(circle at 80% 80%, #10b981 0%, transparent 45%);">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-200 border border-emerald-400/25 mb-5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                {{ $storeSlogan }}
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1]" style="font-family: var(--font-display);">
                Soluciones integrales para potenciar tu producción con
                <span class="text-emerald-300">{{ $storeName }}</span>
            </h1>

            <p class="mt-5 text-base sm:text-lg text-emerald-100/90 leading-relaxed max-w-2xl">
                {{ $homeDescription }}
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                <a href="{{ route('shop.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-500 text-white font-bold text-sm hover:bg-emerald-400 shadow-lg shadow-emerald-950/30 transition">
                    Explorar la Tienda
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0-5 5m5-5H6" />
                    </svg>
                </a>

                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 text-white font-semibold text-sm border border-white/20 hover:bg-white/20 backdrop-blur-xs transition">
                    <svg class="w-4 h-4 text-emerald-300" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z" />
                    </svg>
                    Consultar por WhatsApp
                </a>
            </div>

            @if ($productCategories->isNotEmpty())
            <div class="mt-10 pt-8 border-t border-white/10">
                <span class="block text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3">Explorar por categoría</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($productCategories as $category)
                    <a href="{{ route('shop.category', $category->slug) }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-emerald-50 hover:bg-emerald-500 hover:text-white transition">
                        {{ $category->name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Productos destacados --}}
@if ($featuredProducts->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Catálogo</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1" style="font-family: var(--font-display);">
                Productos destacados
            </h2>
        </div>
        <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
            Ver todos los productos &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($featuredProducts as $product)
        <article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-200 transition flex flex-col">
            <a href="{{ route('shop.show', $product->slug) }}" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
                @if ($product->image)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center text-slate-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 16 4.586-4.586a2 2 0 0 1 2.828 0L16 16m-2-2 1.586-1.586a2 2 0 0 1 2.828 0L20 14m-6-6h.01M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>
                @endif

                @if ($product->is_featured)
                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-400 text-amber-950">
                    Destacado
                </span>
                @endif
            </a>

            <div class="p-5 flex-1 flex flex-col">
                @if ($product->category)
                <span class="text-xs font-semibold text-emerald-700 mb-1">{{ $product->category->name }}</span>
                @endif
                <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-emerald-700 transition">
                    <a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                </h3>
                <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100 mt-4">
                    @if ($product->latestPrice)
                    <span class="text-lg font-extrabold text-slate-900">
                        Bs {{ number_format((float) $product->latestPrice->price, 2) }}
                    </span>
                    @else
                    <span class="text-xs font-semibold text-emerald-700">Consultar</span>
                    @endif
                    <a href="{{ route('shop.show', $product->slug) }}" class="text-xs font-semibold text-slate-500 group-hover:text-emerald-700">
                        Ver detalle &rarr;
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endif

{{-- Servicios --}}
@if ($services->isNotEmpty())
<section class="bg-white border-y border-slate-200/80 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Asesoría y Soporte</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1" style="font-family: var(--font-display);">
                    Nuestros Servicios
                </h2>
            </div>
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                Ver todos los servicios &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach ($services as $service)
            <article class="group bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden hover:bg-white hover:shadow-md hover:border-emerald-200 transition flex flex-col">
                <a href="{{ route('services.show', $service->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                    @if ($service->featured_image)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($service->featured_image) }}"
                        alt="{{ $service->title }}"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-emerald-50 to-teal-100 flex items-center justify-center text-emerald-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
                        </svg>
                    </div>
                    @endif
                </a>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition" style="font-family: var(--font-display);">
                        <a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                    </h3>
                    @if ($service->summary)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $service->summary }}</p>
                    @endif
                    <div class="mt-auto pt-4">
                        <a href="{{ route('services.show', $service->slug) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                            Conocer más &rarr;
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Últimos artículos del Blog --}}
@if ($latestPosts->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Contenido Técnico</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1" style="font-family: var(--font-display);">
                Últimos artículos del Blog
            </h2>
        </div>
        <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
            Ir al blog &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
        @foreach ($latestPosts as $post)
        <article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-200 transition flex flex-col">
            <a href="{{ route('blog.show', $post->slug) }}" class="relative block aspect-[16/10] bg-slate-100 overflow-hidden">
                @if ($post->featured_image)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image) }}"
                    alt="{{ $post->title }}"
                    loading="lazy"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @endif
                @if ($post->category)
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-emerald-800 shadow-xs">
                    {{ $post->category->name }}
                </span>
                @endif
            </a>
            <div class="p-6 flex-1 flex flex-col">
                <span class="text-xs text-slate-400 mb-2">{{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }} &middot; {{ $post->reading_time }} min</span>
                <h3 class="text-lg font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition" style="font-family: var(--font-display);">
                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                </h3>
                @if ($post->excerpt)
                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3">{{ $post->excerpt }}</p>
                @endif
                <div class="mt-auto pt-4">
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        Leer artículo &rarr;
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endif
@endsection