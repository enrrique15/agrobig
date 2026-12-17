@extends('layouts.public')

@section('title', $product->meta_title ?: $product->name)
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) ($product->description ?: $product->long_description)), 160))

@section('content')
    @php
        $images = collect();
        if ($product->image) {
            $images->push(\Illuminate\Support\Facades\Storage::disk('public')->url($product->image));
        }
        foreach ($product->gallery ?? [] as $galleryPath) {
            if ($galleryPath) {
                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($galleryPath);
                if (! $images->contains($url)) {
                    $images->push($url);
                }
            }
        }
        $mainImage = $images->first();
        $technicalSheetUrl = $product->technical_sheet
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->technical_sheet)
            : null;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        {{-- Breadcrumb --}}
        <nav class="text-xs font-medium text-slate-500 flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition">Inicio</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-emerald-700 transition">Tienda</a>
            @if ($product->category)
                <span>/</span>
                <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-emerald-700 transition">
                    {{ $product->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $product->name }}</span>
        </nav>

        {{-- Hero del producto: izquierda información, derecha imagen + galería + lupa (en móvil imagen primero) --}}
        <section class="bg-white rounded-3xl border border-sand-200 shadow-xs p-6 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                {{-- Columna izquierda en desktop: Título, categoría, descripción corta, último precio, ficha y WhatsApp --}}
                <div class="lg:col-span-6 order-2 lg:order-1 flex flex-col">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if ($product->category)
                            <a href="{{ route('shop.category', $product->category->slug) }}"
                               class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        @if ($product->is_featured)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-600 text-white">
                                Destacado
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight" style="font-family: var(--font-display);">
                        {{ $product->name }}
                    </h1>

                    @if ($product->brand || $product->presentation || $product->sku)
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                            @if ($product->brand)
                                <span>Marca: <strong class="text-slate-700">{{ $product->brand }}</strong></span>
                            @endif
                            @if ($product->presentation)
                                <span>Presentación: <strong class="text-slate-700">{{ $product->presentation }}</strong></span>
                            @endif
                            @if ($product->sku)
                                <span>SKU: <strong class="text-slate-700">{{ $product->sku }}</strong></span>
                            @endif
                        </div>
                    @endif

                    @if ($product->description)
                        <p class="mt-5 text-slate-600 text-base leading-relaxed">
                            {{ $product->description }}
                        </p>
                    @endif

                    {{-- Último precio --}}
                    <div class="mt-6 p-5 rounded-2xl bg-sand-100/80 border border-sand-200">
                        <span class="block text-xs font-bold uppercase tracking-wider text-earth-600">Último precio registrado</span>
                        @if ($product->latestPrice)
                            <div class="mt-1 flex items-baseline gap-3">
                                <span class="text-3xl sm:text-4xl font-extrabold text-emerald-700">
                                    Bs {{ number_format((float) $product->latestPrice->price, 2) }}
                                </span>
                                @if ($product->latestPrice->effective_date)
                                    <span class="text-xs text-slate-400">
                                        Actualizado el {{ \Illuminate\Support\Carbon::parse($product->latestPrice->effective_date)->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <p class="mt-1 text-xl font-bold text-slate-800">Precio a consultar</p>
                        @endif
                    </div>

                    {{-- Acciones: Consultar por WhatsApp + Ficha técnica (si existe) --}}
                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                           class="flex-1 inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 shadow-sm shadow-emerald-600/25 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z"/>
                            </svg>
                            Consultar por WhatsApp
                        </a>

                        @if ($technicalSheetUrl)
                            <a href="{{ $technicalSheetUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl border border-slate-300 bg-white text-slate-800 font-semibold text-sm hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/40 transition">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 10v6m0 0-3-3m3 3 3-3m2 8H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/>
                                </svg>
                                Ver ficha técnica (PDF)
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Columna derecha en desktop (primero en móvil): Imagen con efecto lupa + galería --}}
                <div class="lg:col-span-6 order-1 lg:order-2">
                    <div id="product-zoom-container"
                         class="relative aspect-square rounded-2xl bg-slate-100 border border-slate-200/80 overflow-hidden cursor-zoom-in select-none group">
                        @if ($mainImage)
                            <img
                                id="product-main-image"
                                src="{{ $mainImage }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-contain bg-white transition-transform duration-150 ease-out will-change-transform"
                            >
                            <div id="product-zoom-badge"
                                 class="pointer-events-none absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/75 text-white text-xs font-medium backdrop-blur-xs transition-opacity duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M11 8v6m-3-3h6m4 0a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                                </svg>
                                Pasa el cursor para acercar
                            </div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 16 4.586-4.586a2 2 0 0 1 2.828 0L16 16m-2-2 1.586-1.586a2 2 0 0 1 2.828 0L20 14m-6-6h.01M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    @if ($images->count() > 1)
                        <div class="mt-4 grid grid-cols-4 sm:grid-cols-5 gap-3">
                            @foreach ($images as $index => $imageUrl)
                                <button
                                    type="button"
                                    data-gallery-thumb
                                    data-image-src="{{ $imageUrl }}"
                                    class="aspect-square rounded-xl overflow-hidden border-2 bg-white transition focus:outline-none {{ $index === 0 ? 'border-emerald-600 ring-2 ring-emerald-200' : 'border-slate-200 hover:border-emerald-400' }}"
                                >
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }} - vista {{ $index + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Descripción larga --}}
        @if ($product->long_description)
            <section class="mt-10 bg-white rounded-3xl border border-sand-200 shadow-xs p-6 sm:p-8 lg:p-10">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-earth-600 mb-2">
                    <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
                    Información técnica
                </p>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 pb-4 border-b border-sand-200" style="font-family: var(--font-display);">
                    Descripción detallada
                </h2>
                <div class="mt-6 rich-content">
                    {!! $product->long_description !!}
                </div>
            </section>
        @endif

        {{-- Productos relacionados --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-14">
                <div class="flex items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900" style="font-family: var(--font-display);">Productos relacionados</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Otras opciones que te pueden interesar</p>
                    </div>
                    <a href="{{ $product->category ? route('shop.category', $product->category->slug) : route('shop.index') }}"
                       class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                        Ver más &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <article class="group bg-white rounded-2xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                            <a href="{{ route('shop.show', $related->slug) }}" class="block aspect-[4/3] bg-slate-100 overflow-hidden">
                                @if ($related->image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($related->image) }}"
                                        alt="{{ $related->name }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 16 4.586-4.586a2 2 0 0 1 2.828 0L16 16m-2-2 1.586-1.586a2 2 0 0 1 2.828 0L20 14m-6-6h.01M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                                        </svg>
                                    </div>
                                @endif
                            </a>
                            <div class="p-4 flex-1 flex flex-col">
                                @if ($related->category)
                                    <span class="text-xs font-semibold text-emerald-700 mb-1">{{ $related->category->name }}</span>
                                @endif
                                <h3 class="font-bold text-slate-900 text-sm leading-snug group-hover:text-emerald-700 transition">
                                    <a href="{{ route('shop.show', $related->slug) }}">{{ $related->name }}</a>
                                </h3>
                                <div class="mt-auto pt-3 flex items-center justify-between">
                                    @if ($related->latestPrice)
                                        <span class="font-extrabold text-slate-900 text-base">
                                            Bs {{ number_format((float) $related->latestPrice->price, 2) }}
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold text-emerald-700">Consultar</span>
                                    @endif
                                    <a href="{{ route('shop.show', $related->slug) }}" class="text-xs font-semibold text-slate-500 group-hover:text-emerald-700">
                                        Ver &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('product-zoom-container');
            const mainImage = document.getElementById('product-main-image');
            const zoomBadge = document.getElementById('product-zoom-badge');
            const thumbs = document.querySelectorAll('[data-gallery-thumb]');

            if (container && mainImage) {
                const zoomScale = 2.15;

                container.addEventListener('mousemove', (event) => {
                    const rect = container.getBoundingClientRect();
                    const x = ((event.clientX - rect.left) / rect.width) * 100;
                    const y = ((event.clientY - rect.top) / rect.height) * 100;

                    mainImage.style.transformOrigin = `${x}% ${y}%`;
                    mainImage.style.transform = `scale(${zoomScale})`;
                    if (zoomBadge) zoomBadge.style.opacity = '0';
                });

                container.addEventListener('mouseleave', () => {
                    mainImage.style.transformOrigin = 'center center';
                    mainImage.style.transform = 'scale(1)';
                    if (zoomBadge) zoomBadge.style.opacity = '1';
                });
            }

            thumbs.forEach((thumb) => {
                thumb.addEventListener('click', () => {
                    const src = thumb.getAttribute('data-image-src');
                    if (mainImage && src) {
                        mainImage.src = src;
                    }

                    thumbs.forEach((item) => {
                        item.classList.remove('border-emerald-600', 'ring-2', 'ring-emerald-200');
                        item.classList.add('border-slate-200');
                    });

                    thumb.classList.remove('border-slate-200');
                    thumb.classList.add('border-emerald-600', 'ring-2', 'ring-emerald-200');
                });
            });
        });
    </script>
@endpush
