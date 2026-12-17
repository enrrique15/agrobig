@extends('layouts.public')

@section('title', $activeCategory ? ($activeCategory->meta_title ?: $activeCategory->name . ' - Tienda') : 'Tienda de Productos')
@section('meta_description', $activeCategory?->meta_description ?: 'Explora nuestro catálogo completo de insumos y productos agropecuarios.')

@section('content')
    {{-- Header / Hero --}}
    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-14">
            <nav class="text-xs font-medium text-emerald-200 flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a>
                <span>/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-white transition">Tienda</a>
                @if ($activeCategory)
                    <span>/</span>
                    <span class="text-white">{{ $activeCategory->name }}</span>
                @endif
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-harvest-300 mb-3">
                        <span class="w-8 h-0.5 bg-harvest-400 rounded-full"></span>
                        Catálogo Agropecuario
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight" style="font-family: var(--font-display);">
                        {{ $activeCategory ? $activeCategory->name : 'Catálogo de Productos' }}
                    </h1>
                    <p class="mt-2.5 text-emerald-100/90 text-sm sm:text-base">
                        {{ $activeCategory?->description ?: 'Encuentra insumos, productos y soluciones técnicas para potenciar tu producción.' }}
                    </p>
                </div>

                {{-- Buscador rápido --}}
                <form method="GET" action="{{ $activeCategory ? route('shop.category', $activeCategory->slug) : route('shop.index') }}" class="w-full lg:w-96">
                    @if ($brand)
                        <input type="hidden" name="marca" value="{{ $brand }}">
                    @endif
                    @if ($featuredOnly)
                        <input type="hidden" name="destacados" value="1">
                    @endif
                    @if ($sort !== 'orden')
                        <input type="hidden" name="orden" value="{{ $sort }}">
                    @endif
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Buscar producto, marca o SKU..."
                            class="w-full pl-11 pr-24 py-3 rounded-xl bg-white text-slate-900 placeholder:text-slate-400 text-sm shadow-lg shadow-emerald-950/20 focus:outline-none focus:ring-2 focus:ring-emerald-400"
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
        </div>
    </section>

    {{-- Main Catalog Layout --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Sidebar de filtros --}}
            <aside class="lg:col-span-3 space-y-6">
                {{-- Categorías --}}
                <div class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-earth-600 mb-3">Categorías</h2>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('shop.index', array_filter(['q' => $search, 'marca' => $brand, 'destacados' => $featuredOnly ? 1 : null, 'orden' => $sort !== 'orden' ? $sort : null])) }}"
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ ! $activeCategory ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <span>Todos los productos</span>
                            </a>
                        </li>
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('shop.category', array_merge(['slug' => $category->slug], array_filter(['q' => $search, 'marca' => $brand, 'destacados' => $featuredOnly ? 1 : null, 'orden' => $sort !== 'orden' ? $sort : null]))) }}"
                                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ $activeCategory?->id === $category->id ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <span class="truncate">{{ $category->name }}</span>
                                    <span class="ml-2 text-xs px-2 py-0.5 rounded-full {{ $activeCategory?->id === $category->id ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $category->products_count }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Filtros adicionales --}}
                <form method="GET" action="{{ $activeCategory ? route('shop.category', $activeCategory->slug) : route('shop.index') }}" class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs space-y-5">
                    @if ($search)
                        <input type="hidden" name="q" value="{{ $search }}">
                    @endif
                    @if ($sort !== 'orden')
                        <input type="hidden" name="orden" value="{{ $sort }}">
                    @endif

                    <h2 class="text-xs font-bold uppercase tracking-wider text-earth-600">Filtrar</h2>

                    @if ($brands->isNotEmpty())
                        <div>
                            <label for="marca" class="block text-xs font-semibold text-slate-600 mb-1.5">Marca</label>
                            <select id="marca" name="marca" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none">
                                <option value="">Todas las marcas</option>
                                @foreach ($brands as $brandItem)
                                    <option value="{{ $brandItem }}" @selected($brand === $brandItem)>{{ $brandItem }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="destacados" value="1" @checked($featuredOnly)
                               class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-sm text-slate-700 font-medium">Solo productos destacados</span>
                    </label>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                            Aplicar
                        </button>
                        @if ($search || $brand || $featuredOnly || $activeCategory)
                            <a href="{{ route('shop.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
            </aside>

            {{-- Grid de productos --}}
            <div class="lg:col-span-9">
                {{-- Barra superior de resultados y orden --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 bg-white rounded-2xl border border-sand-200 px-5 py-3.5 shadow-xs">
                    <p class="text-sm text-slate-600">
                        Mostrando <span class="font-semibold text-slate-900">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span>
                        de <span class="font-semibold text-slate-900">{{ $products->total() }}</span> productos
                    </p>

                    <form method="GET" action="{{ $activeCategory ? route('shop.category', $activeCategory->slug) : route('shop.index') }}" class="flex items-center gap-2">
                        @if ($search)
                            <input type="hidden" name="q" value="{{ $search }}">
                        @endif
                        @if ($brand)
                            <input type="hidden" name="marca" value="{{ $brand }}">
                        @endif
                        @if ($featuredOnly)
                            <input type="hidden" name="destacados" value="1">
                        @endif
                        <label for="orden" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Ordenar por:</label>
                        <select id="orden" name="orden" onchange="this.form.submit()"
                                class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none">
                            <option value="orden" @selected($sort === 'orden')>Destacados / Orden</option>
                            <option value="recientes" @selected($sort === 'recientes')>Más recientes</option>
                            <option value="precio_asc" @selected($sort === 'precio_asc')>Precio: menor a mayor</option>
                            <option value="precio_desc" @selected($sort === 'precio_desc')>Precio: mayor a menor</option>
                            <option value="nombre" @selected($sort === 'nombre')>Nombre (A-Z)</option>
                        </select>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7m16 0v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-5m16 0h-2.586a1 1 0 0 0-.707.293l-2.414 2.414a1 1 0 0 1-.707.293h-3.172a1 1 0 0 1-.707-.293l-2.414-2.414A1 1 0 0 0 6.586 13H4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">No encontramos productos</h3>
                        <p class="text-sm text-slate-500 mt-1">Prueba cambiando los filtros o el término de búsqueda.</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center mt-5 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                            Ver todo el catálogo
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($products as $product)
                            <article class="group bg-white rounded-2xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                                <a href="{{ route('shop.show', $product->slug) }}" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
                                    @if ($product->image)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 16 4.586-4.586a2 2 0 0 1 2.828 0L16 16m-2-2 1.586-1.586a2 2 0 0 1 2.828 0L20 14m-6-6h.01M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    @if ($product->is_featured)
                                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide bg-emerald-600 text-white shadow-xs">
                                            Destacado
                                        </span>
                                    @endif
                                </a>

                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="flex items-center justify-between gap-2 text-xs mb-2">
                                        @if ($product->category)
                                            <a href="{{ route('shop.category', $product->category->slug) }}" class="font-semibold text-emerald-700 hover:underline truncate">
                                                {{ $product->category->name }}
                                            </a>
                                        @endif
                                        @if ($product->presentation)
                                            <span class="text-slate-400 shrink-0">{{ $product->presentation }}</span>
                                        @endif
                                    </div>

                                    <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-emerald-700 transition">
                                        <a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>

                                    @if ($product->description)
                                        <p class="mt-2 text-sm text-slate-500 line-clamp-2">{{ $product->description }}</p>
                                    @endif

                                    <div class="mt-auto pt-4 flex items-end justify-between gap-3 border-t border-slate-100 mt-4">
                                        <div>
                                            <span class="block text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Precio</span>
                                            @if ($product->latestPrice)
                                                <span class="text-lg font-extrabold text-slate-900">
                                                    Bs {{ number_format((float) $product->latestPrice->price, 2) }}
                                                </span>
                                            @else
                                                <span class="text-sm font-semibold text-emerald-700">Consultar</span>
                                            @endif
                                        </div>

                                        <a href="{{ route('shop.show', $product->slug) }}"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-emerald-600 transition">
                                            Ver detalle
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-10">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
