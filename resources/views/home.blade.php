@extends('layouts.public')

@section('title', 'Inicio')
@section('meta_description', $homeDescription)
@if ($homeKeywords)
@section('meta_keywords', $homeKeywords)
@endif

@section('content')
{{-- Hero Slider dinámico (o hero por defecto si aún no hay slides activos) --}}
@if ($sliders->isNotEmpty())
<section id="home-hero-slider" class="relative overflow-hidden bg-slate-950 text-white select-none">
    <div class="relative min-h-[460px] sm:min-h-[540px] lg:min-h-[600px]">
        @foreach ($sliders as $index => $slide)
        <div
            data-slide
            data-slide-index="{{ $index }}"
            class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}">
            <img
                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slide->background_image) }}"
                alt="{{ $slide->title }}"
                class="w-full h-full object-cover"
                @if ($index> 0) loading="lazy" @endif
            >
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-emerald-950/65 to-slate-950/35"></div>

            <div class="absolute inset-0 flex items-center">
                <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-16">
                    <div class="max-w-2xl">
                        @if ($slide->badge)
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/25 text-emerald-200 border border-emerald-400/30 backdrop-blur-xs mb-4">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            {{ $slide->badge }}
                        </span>
                        @endif

                        <h1 class="text-5xl sm:text-5xl lg:text-5xl font-bold tracking-tight leading-[1.1] text-white" style="font-family: var(--font-display);">
                            {{ $slide->title }}
                        </h1>

                        @if ($slide->description)
                        <p class="mt-4 text-base sm:text-lg text-slate-100/90 leading-relaxed max-w-xl">
                            {{ $slide->description }}
                        </p>
                        @endif

                        @if (! empty($slide->buttons))
                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            @foreach ($slide->buttons as $button)
                            @if (! empty($button['label']) && ! empty($button['url']))
                            @php
                            $isSecondary = ($button['style'] ?? 'primary') === 'secondary';
                            $openNewTab = ! empty($button['new_tab']);
                            @endphp
                            <a href="{{ $button['url'] }}"
                                @if ($openNewTab) target="_blank" rel="noopener noreferrer" @endif
                                class="{{ $isSecondary
                                                   ? 'inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/15 text-white font-semibold text-sm border border-white/25 hover:bg-white/25 backdrop-blur-xs transition'
                                                   : 'inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-500 text-white font-bold text-sm hover:bg-emerald-400 shadow-lg shadow-emerald-950/30 transition' }}">
                                {{ $button['label'] }}
                                @if (! $isSecondary)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0-5 5m5-5H6" />
                                </svg>
                                @endif
                            </a>
                            @endif
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if ($sliders->count() > 1)
    <button type="button" data-slider-prev aria-label="Slide anterior"
        class="hidden sm:inline-flex items-center justify-center w-11 h-11 rounded-full bg-slate-950/50 text-white border border-white/15 hover:bg-emerald-600 backdrop-blur-xs transition absolute left-4 lg:left-6 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>
    <button type="button" data-slider-next aria-label="Siguiente slide"
        class="hidden sm:inline-flex items-center justify-center w-11 h-11 rounded-full bg-slate-950/50 text-white border border-white/15 hover:bg-emerald-600 backdrop-blur-xs transition absolute right-4 lg:right-6 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
        @foreach ($sliders as $index => $slide)
        <button
            type="button"
            data-slider-dot="{{ $index }}"
            aria-label="Ir al slide {{ $index + 1 }}"
            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer {{ $index === 0 ? 'w-8 bg-emerald-400' : 'w-2.5 bg-white/45 hover:bg-white/80' }}"></button>
        @endforeach
    </div>
    @endif
</section>
@endif
{{-- Precios del mes --}}

{{-- Monitor de Precios estilo Dashboard (API REST sin recargar) --}}
@if ($monitorProducts->isNotEmpty())
<section id="price-monitor-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1" style="font-family: var(--font-display);">
                Evolución y Monitor de Precios
            </h2>
        </div>
        <span id="price-monitor-status" class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-3 py-1.5 rounded-full self-start sm:self-auto">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            {{ ucfirst(now()->locale('es')->translatedFormat('F')) }} - Santa Cruz, Bolivia
        </span>
    </div>

    {{-- Barra de filtros (3 columnas, estilo Filament Dashboard) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs mb-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="pm-product-select" class="block text-xs font-semibold text-slate-600 mb-1.5">Producto</label>
                <select id="pm-product-select"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none">
                    <option value="">Todos los productos</option>
                    @foreach ($monitorProducts as $mp)
                    <option value="{{ $mp->id }}">
                        {{ $mp->abreviation ? "[{$mp->abreviation}] " : '' }}{{ $mp->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label for="pm-start-date" class="block text-xs font-semibold text-slate-600 mb-1.5">Desde</label>
                <input type="date" id="pm-start-date" max="{{ now()->toDateString() }}"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none">
            </div>
            <div class="md:col-span-3">
                <label for="pm-end-date" class="block text-xs font-semibold text-slate-600 mb-1.5">Hasta</label>
                <input type="date" id="pm-end-date" max="{{ now()->toDateString() }}"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none">
            </div>
            <div class="md:col-span-1">
                <button type="button" id="pm-reset-btn"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer">
                    Limpiar
                </button>
            </div>
        </div>
    </div>

    {{-- Fila principal: 1 col Tarjeta Verde Degradada + 2 cols Gráfica de Evolución --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Tarjeta verde estilo Dashboard --}}
        <div class="lg:col-span-1 rounded-2xl p-5 shadow-sm text-white flex flex-col justify-between min-h-[240px]"
            style="background: linear-gradient(178deg, rgba(6, 78, 59, 1) 0%, rgb(5 125 88) 100%);">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/95">
                        Último Precio Registrado
                    </p>
                    <span id="pm-card-abbr" class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-white/15 text-emerald-100 hidden"></span>
                </div>
                <p id="pm-card-product-name" class="text-xs text-emerald-100/90 mt-1 truncate">
                    Cargando datos...
                </p>

                <div class="mt-4 flex items-baseline justify-between gap-2">
                    <span class="text-4xl font-extrabold tracking-tight leading-none">
                        <span id="pm-card-price">0.00</span>
                        <span class="text-xl font-medium text-emerald-200">Bs</span>
                    </span>

                    <div id="pm-card-variation" class="flex items-center gap-1 font-bold text-lg text-emerald-200">
                        <span id="pm-card-variation-icon"></span>
                        <span id="pm-card-variation-text">0.00%</span>
                    </div>
                </div>

                <p class="text-xs text-white/80 mt-2">
                    Variación según rango de fecha
                </p>
            </div>

            {{-- Caja inferior de Tendencia General --}}
            <div class="mt-5 rounded-xl p-3.5 flex items-start gap-3 border border-white/20"
                style="background-color: rgba(255, 255, 255, 0.88);">
                <div id="pm-trend-icon-wrap"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 text-slate-600 border border-slate-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14" />
                    </svg>
                </div>
                <div class="text-xs leading-snug">
                    <p class="font-bold uppercase tracking-wide text-slate-900">
                        TENDENCIA GENERAL: <span id="pm-trend-title" class="text-slate-600">ESTABLE</span>
                    </p>
                    <p id="pm-trend-description" class="text-slate-800 mt-0.5 leading-relaxed">
                        Selecciona un producto o rango de fechas para analizar la tendencia.
                    </p>
                </div>
            </div>
        </div>

        {{-- Gráfica de Evolución del Precio --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900" style="font-family: var(--font-display);">
                        Evolución del Precio
                    </h3>
                    <p id="pm-chart-subtitle" class="text-xs text-slate-500 mt-0.5">
                        Historial reciente de precios registrados (Bs)
                    </p>
                </div>
                <a id="pm-chart-product-link" href="{{ route('shop.index') }}"
                    class="hidden text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                    Ver ficha del producto &rarr;
                </a>
            </div>
            <div class="relative flex-1 min-h-[200px] mt-4">
                <canvas id="pm-price-chart"></canvas>
                <div id="pm-chart-empty" class="hidden absolute inset-0 flex items-center justify-center text-sm text-slate-400">
                    No hay historial de precios para el rango seleccionado.
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de Productos (estilo ProductPriceTableList) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-900" style="font-family: var(--font-display);">Productos</h3>
                <p class="text-xs text-slate-500">Haz clic en cualquier fila para ver su evolución en la gráfica</p>
            </div>
            <span id="pm-table-count" class="text-xs font-semibold text-slate-500"></span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Imagen</th>
                        <th class="py-3 px-4">Abreviación</th>
                        <th class="py-3 px-4">Producto</th>
                        <th class="py-3 px-4">Precio Actual</th>
                        <th class="py-3 px-4">Variación</th>
                        <th class="py-3 px-4">Tendencia</th>
                        <th class="py-3 px-4">Presentación</th>
                        <th class="py-3 px-4">Stock</th>
                    </tr>
                </thead>
                <tbody id="pm-table-body" class="divide-y divide-slate-100 text-sm">
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400 text-sm">
                            Cargando precios del mercado...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Consulta de precios al por mayor --}}
    <div class="mt-6 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 p-6 text-center">
        <p class="text-sm sm:text-base font-medium text-slate-700 max-w-2xl mx-auto">
            Si necesitas saber los precios al por mayor, puedes contactarnos haciendo clic en el siguiente botón.
        </p>
        <div class="mt-4">
            <a href="{{ $wholesaleWhatsappUrl }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 shadow-sm shadow-emerald-600/25 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z" />
                </svg>
                Consultar precios al por mayor por WhatsApp
            </a>
        </div>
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
{{-- Quiénes somos --}}
<section class="bg-slate-50 border-b border-slate-200/80 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            {{-- Primera columna: Eslogan, Título, Contenido y Botón --}}
            <div class="lg:col-span-6 space-y-5">
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-3.5 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Compartiremos tu crecimiento
                </p>

                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight" style="font-family: var(--font-display);">
                    Confía en nuestra experiencia
                </h2>

                <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
                    <p>
                        <strong class="text-slate-800">AgroBig DATA</strong> es una empresa 100% boliviana especializada en la formulación y comercialización de fertilizantes, bioestimulantes y productos para nutrición vegetal equilibrada. Desde nuestra fundación en 2019, nos hemos consolidado como un referente en el sector agrícola nacional, con más de 350 agricultores satisfechos distribuidos en todo el territorio boliviano, desde Santa Cruz hasta los valles y el altiplano. Nuestro equipo está conformado por ingenieros agrónomos altamente capacitados con amplia experiencia en campo, quienes ofrecen asesoramiento técnico personalizado, realizan análisis de suelos especializados y diseñan planes nutricionales específicos para cada tipo de cultivo y condición climática.
                    </p>
                    <p>
                        En AgroBig DATA entendemos que cada productor enfrenta desafíos únicos, por ello nuestro enfoque va más allá de la simple venta de productos. Trabajamos codo a codo con nuestros clientes, desarrollando estrategias integrales de nutrición vegetal que garanticen cosechas abundantes y de calidad superior. Nuestros productos están formulados con tecnología de punta e incluyen algas marinas, aminoácidos, ácidos fúlvicos y minerales esenciales. Lo que nos diferencia es nuestra filosofía de precios accesibles sin comprometer la calidad, democratizando la tecnología agrícola en Bolivia. Con cada cosecha exitosa y cada agricultor satisfecho, reafirmamos nuestro compromiso con la seguridad alimentaria y el desarrollo sostenible del campo boliviano.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-2 border-t border-slate-200/80">
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">2019</span>
                        <span class="text-xs text-slate-500">Año de fundación</span>
                    </div>
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">+350</span>
                        <span class="text-xs text-slate-500">Agricultores satisfechos</span>
                    </div>
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">100%</span>
                        <span class="text-xs text-slate-500">Empresa boliviana</span>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 shadow-sm shadow-emerald-600/25 transition">
                        Más información
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Segunda columna: Imagen --}}
            <div class="lg:col-span-6">
                @php
                $aboutImage = file_exists(public_path('images/experiencia.webp'))
                ? asset('images/experiencia.webp')
                : 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1000&q=80';
                @endphp
                <div class="relative">
                    <div class="absolute -inset-3 rounded-3xl bg-gradient-to-tr from-emerald-500/20 to-teal-400/10 blur-xl pointer-events-none"></div>
                    <div class="relative rounded-3xl overflow-hidden border border-slate-200/80 shadow-lg bg-slate-200 aspect-[4/3] lg:aspect-[4/5]">
                        <img
                            src="{{ $aboutImage }}"
                            alt="AgroBig DATA - Confía en nuestra experiencia"
                            loading="lazy"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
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

{{-- Banner de contáctanos (ancho completo) --}}
@php
    $contactBannerImage = file_exists(public_path('images/banner-contacto.jpg'))
        ? asset('images/banner-contacto.jpg')
        : 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80';
@endphp
<section class="relative w-full overflow-hidden bg-emerald-950 text-white py-16 sm:py-20 lg:py-24">
    {{-- Imagen de fondo de ancho completo --}}
    <img
        src="{{ $contactBannerImage }}"
        alt="AgroBig DATA - ¿Por qué elegirnos?"
        loading="lazy"
        class="absolute inset-0 w-full h-full object-cover"
    >
    {{-- Overlay degradado para contraste --}}
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/92 via-emerald-900/82 to-slate-950/85"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Eslogan, título y contenido --}}
            <div class="lg:col-span-8 space-y-4">
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-3.5 py-1.5 rounded-full backdrop-blur-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Tenemos el fertilizante que un cultivo necesita
                </p>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-tight" style="font-family: var(--font-display);">
                    ¿Por qué elegirnos?
                </h2>

                <p class="text-base sm:text-lg text-emerald-50/90 leading-relaxed max-w-2xl">
                    AgroBig DATA transforma la forma de producir en el campo con soluciones inteligentes que combinan la tecnología y datos reales. Al elegir nuestros servicios y productos, garantizas mayor rendimiento, ahorro y decisiones más acertadas para hacer crecer tu negocio agrícola con innovación y confianza.
                </p>
            </div>

            {{-- Bloque CTA de asesoría --}}
            <div class="lg:col-span-4">
                <div class="rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md p-6 sm:p-7 text-center lg:text-left shadow-xl shadow-slate-950/20">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-300">Atención personalizada</p>
                    <h3 class="mt-1.5 text-xl sm:text-2xl font-bold text-white" style="font-family: var(--font-display);">
                        ¿Necesitas asesoría?
                    </h3>
                    <p class="mt-2 text-sm text-emerald-100/85 leading-relaxed">
                        Habla directamente con nuestro equipo técnico y recibe una recomendación para tu cultivo.
                    </p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                       class="mt-5 w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-emerald-500 text-white font-bold text-sm hover:bg-emerald-400 shadow-lg shadow-emerald-950/30 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z" />
                        </svg>
                        Contáctanos
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('home-hero-slider');
        if (!slider) return;

        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        if (slides.length <= 1) return;

        const dots = Array.from(slider.querySelectorAll('[data-slider-dot]'));
        const prevBtn = slider.querySelector('[data-slider-prev]');
        const nextBtn = slider.querySelector('[data-slider-next]');

        let current = 0;
        let timer = null;
        let touchStartX = 0;

        const goTo = (index) => {
            current = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === current;
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('z-10', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('z-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
            });

            dots.forEach((dot, i) => {
                const active = i === current;
                dot.classList.toggle('w-8', active);
                dot.classList.toggle('bg-emerald-400', active);
                dot.classList.toggle('w-2.5', !active);
                dot.classList.toggle('bg-white/45', !active);
            });
        };

        const startAutoplay = () => {
            stopAutoplay();
            timer = setInterval(() => goTo(current + 1), 6000);
        };

        const stopAutoplay = () => {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        };

        prevBtn?.addEventListener('click', () => {
            goTo(current - 1);
            startAutoplay();
        });

        nextBtn?.addEventListener('click', () => {
            goTo(current + 1);
            startAutoplay();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                goTo(index);
                startAutoplay();
            });
        });

        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);

        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, {
            passive: true
        });

        slider.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 45) {
                goTo(diff > 0 ? current + 1 : current - 1);
                startAutoplay();
            }
        }, {
            passive: true
        });

        startAutoplay();
    });
</script>

@if ($monitorProducts->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const section = document.getElementById('price-monitor-section');
        if (!section) return;

        const apiUrl = @js(url('/api/products'));
        const productUrlBase = @js(url('/productos'));

        const productSelect = document.getElementById('pm-product-select');
        const startInput = document.getElementById('pm-start-date');
        const endInput = document.getElementById('pm-end-date');
        const resetBtn = document.getElementById('pm-reset-btn');

        const cardAbbr = document.getElementById('pm-card-abbr');
        const cardName = document.getElementById('pm-card-product-name');
        const cardPrice = document.getElementById('pm-card-price');
        const cardVariation = document.getElementById('pm-card-variation');
        const cardVariationIcon = document.getElementById('pm-card-variation-icon');
        const cardVariationText = document.getElementById('pm-card-variation-text');
        const trendIconWrap = document.getElementById('pm-trend-icon-wrap');
        const trendTitle = document.getElementById('pm-trend-title');
        const trendDescription = document.getElementById('pm-trend-description');

        const chartCanvas = document.getElementById('pm-price-chart');
        const chartEmpty = document.getElementById('pm-chart-empty');
        const chartSubtitle = document.getElementById('pm-chart-subtitle');
        const chartProductLink = document.getElementById('pm-chart-product-link');

        const tableBody = document.getElementById('pm-table-body');
        const tableCount = document.getElementById('pm-table-count');

        let chartInstance = null;
        let currentItems = [];
        let selectedProductId = null;

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const upArrowSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>';
        const downArrowSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/></svg>';
        const flatSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14"/></svg>';

        const renderFocusedProduct = (product) => {
            if (!product) {
                cardName.textContent = 'Sin datos disponibles';
                cardAbbr.classList.add('hidden');
                cardPrice.textContent = '0.00';
                cardVariationText.textContent = '0.00%';
                cardVariationIcon.innerHTML = '';
                trendTitle.textContent = 'SIN VARIACIÓN';
                trendDescription.textContent = 'No hay suficientes datos para calcular una tendencia.';
                chartEmpty.classList.remove('hidden');
                chartProductLink.classList.add('hidden');
                if (chartInstance) {
                    chartInstance.destroy();
                    chartInstance = null;
                }
                return;
            }

            selectedProductId = product.id;

            cardName.textContent = product.name || '';
            if (product.abreviation) {
                cardAbbr.textContent = product.abreviation;
                cardAbbr.classList.remove('hidden');
            } else {
                cardAbbr.classList.add('hidden');
            }

            cardPrice.textContent = Number(product.price || 0).toFixed(2);

            const sign = product.variation?.sign || '';
            const val = product.variation?.value || '0.00%';
            cardVariationText.textContent = `${sign}${val}`;

            if (sign === '+') {
                cardVariation.className = 'flex items-center gap-1 font-bold text-lg text-red-300';
                cardVariationIcon.innerHTML = upArrowSvg;
            } else if (sign === '-') {
                cardVariation.className = 'flex items-center gap-1 font-bold text-lg text-emerald-300';
                cardVariationIcon.innerHTML = downArrowSvg;
            } else {
                cardVariation.className = 'flex items-center gap-1 font-bold text-lg text-amber-300';
                cardVariationIcon.innerHTML = flatSvg;
            }

            const trendText = (product.trend?.text || 'ESTABLE').toUpperCase();
            trendTitle.textContent = trendText;

            if (trendText === 'AL ALZA') {
                trendIconWrap.className = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500/20 text-red-900 border border-red-500/30';
                trendIconWrap.innerHTML = upArrowSvg;
                trendTitle.className = 'text-red-700';
                trendDescription.textContent = 'El mercado muestra una tendencia creciente. Recomendamos anticipar compras.';
            } else if (trendText === 'A LA BAJA') {
                trendIconWrap.className = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-900 border border-emerald-500/30';
                trendIconWrap.innerHTML = downArrowSvg;
                trendTitle.className = 'text-emerald-800';
                trendDescription.textContent = 'El mercado muestra una tendencia decreciente. Buena oportunidad.';
            } else {
                trendIconWrap.className = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-400/25 text-amber-900 border border-amber-500/40';
                trendIconWrap.innerHTML = flatSvg;
                trendTitle.className = 'text-amber-700';
                trendDescription.textContent = 'Los precios se mantienen estables en el periodo analizado.';
            }

            chartSubtitle.textContent = `${product.name}${product.presentation ? ' · ' + product.presentation : ''}`;
            if (product.slug) {
                chartProductLink.href = `${productUrlBase}/${encodeURIComponent(product.slug)}`;
                chartProductLink.classList.remove('hidden');
            } else {
                chartProductLink.classList.add('hidden');
            }

            const prices = Array.isArray(product.prices) ? product.prices : [];
            if (prices.length === 0) {
                chartEmpty.classList.remove('hidden');
                if (chartInstance) {
                    chartInstance.destroy();
                    chartInstance = null;
                }
            } else {
                chartEmpty.classList.add('hidden');
                const labels = prices.map((p) => p.date);
                const data = prices.map((p) => Number(p.price));

                if (chartInstance) {
                    chartInstance.data.labels = labels;
                    chartInstance.data.datasets[0].data = data;
                    chartInstance.update();
                } else if (window.Chart) {
                    chartInstance = new window.Chart(chartCanvas.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Precio (Bs)',
                                data,
                                fill: 'start',
                                backgroundColor: 'rgba(34, 197, 94, 0.15)',
                                borderColor: 'rgb(22, 163, 74)',
                                borderWidth: 2.5,
                                pointBackgroundColor: 'rgb(22, 163, 74)',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 1.5,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                tension: 0.4,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: false,
                                    grid: {
                                        color: 'rgba(15, 23, 42, 0.06)'
                                    },
                                    ticks: {
                                        callback: (value) => `${value} Bs`,
                                        font: {
                                            size: 11
                                        },
                                    },
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 11
                                        }
                                    },
                                },
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ` ${Number(ctx.parsed.y).toFixed(2)} Bs`,
                                    },
                                },
                            },
                        },
                    });
                }
            }

            tableBody.querySelectorAll('tr[data-product-id]').forEach((row) => {
                const isActive = Number(row.getAttribute('data-product-id')) === Number(product.id);
                row.classList.toggle('bg-emerald-50/70', isActive);
            });
        };

        const renderTable = (items) => {
            tableCount.textContent = `${items.length} ${items.length === 1 ? 'producto' : 'productos'}`;

            if (items.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8" class="py-10 text-center text-slate-400 text-sm">No se encontraron productos para los filtros seleccionados.</td></tr>';
                return;
            }

            tableBody.innerHTML = items.map((item) => {
                const sign = item.variation?.sign || '';
                const val = item.variation?.value || '0.00%';
                const varBadgeClass = sign === '+' ?
                    'bg-red-100 text-red-700' :
                    (sign === '-' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800');

                const trendText = (item.trend?.text || 'ESTABLE').toUpperCase();
                const trendBadgeClass = trendText === 'AL ALZA' ?
                    'bg-red-100 text-red-700' :
                    (trendText === 'A LA BAJA' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800');
                const trendIcon = trendText === 'AL ALZA' ? upArrowSvg : (trendText === 'A LA BAJA' ? downArrowSvg : flatSvg);
                const trendLabel = trendText === 'AL ALZA' ? 'Al alza' : (trendText === 'A LA BAJA' ? 'A la baja' : 'Estable');

                const imgHtml = item.image ?
                    `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="w-10 h-10 rounded-full object-cover border border-slate-200">` :
                    `<div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold">${escapeHtml((item.abreviation || item.name || '?').slice(0, 2).toUpperCase())}</div>`;

                const productLink = item.slug ?
                    `<a href="${productUrlBase}/${encodeURIComponent(item.slug)}" onclick="event.stopPropagation()" class="text-xs font-semibold text-emerald-700 hover:underline ml-2">Ver</a>` :
                    '';

                const isAvailable = Number(item.stock || 0) > 0;
                const stockBadgeClass = isAvailable ?
                    'bg-emerald-100 text-emerald-800' :
                    'bg-red-100 text-red-700';
                const stockLabel = isAvailable ? 'Disponible' : 'No Disponible';

                return `
                    <tr data-product-id="${item.id}" class="hover:bg-slate-50 transition cursor-pointer">
                        <td class="py-3 px-4">${imgHtml}</td>
                        <td class="py-3 px-4 font-semibold text-slate-700 whitespace-nowrap">${escapeHtml(item.abreviation || '—')}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            <span>${escapeHtml(item.name)}</span>
                            ${productLink}
                        </td>
                        <td class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap">Bs ${Number(item.price || 0).toFixed(2)}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold ${varBadgeClass}">
                                ${escapeHtml(sign + val)}
                            </span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold ${trendBadgeClass}">
                                ${trendIcon}
                                <span>${trendLabel}</span>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap">${escapeHtml(item.presentation || '—')}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold ${stockBadgeClass}">
                                ${stockLabel}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('');

            tableBody.querySelectorAll('tr[data-product-id]').forEach((row) => {
                row.addEventListener('click', () => {
                    const id = Number(row.getAttribute('data-product-id'));
                    const found = currentItems.find((p) => Number(p.id) === id);
                    if (found) {
                        renderFocusedProduct(found);
                    }
                });
            });
        };

        const loadPrices = async () => {
            const params = new URLSearchParams();
            if (productSelect.value) params.set('product_id', productSelect.value);
            if (startInput.value) params.set('start_date', startInput.value);
            if (endInput.value) params.set('end_date', endInput.value);

            try {
                const response = await fetch(`${apiUrl}?${params.toString()}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                });
                if (!response.ok) throw new Error('Error consultando la API');

                const payload = await response.json();
                currentItems = Array.isArray(payload.data) ? payload.data : [];

                renderTable(currentItems);

                const preferred = currentItems.find((p) => Number(p.id) === Number(selectedProductId)) || currentItems[0] || null;
                renderFocusedProduct(preferred);
            } catch (err) {
                tableBody.innerHTML = '<tr><td colspan="8" class="py-8 text-center text-red-500 text-sm">No se pudieron cargar los precios. Intenta nuevamente.</td></tr>';
            }
        };

        productSelect.addEventListener('change', loadPrices);
        startInput.addEventListener('change', loadPrices);
        endInput.addEventListener('change', loadPrices);
        resetBtn.addEventListener('click', () => {
            productSelect.value = '';
            startInput.value = '';
            endInput.value = '';
            selectedProductId = null;
            loadPrices();
        });

        loadPrices();
    });
</script>
@endif
@endpush