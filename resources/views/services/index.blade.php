@extends('layouts.public')

@section('title', 'Nuestros Servicios')
@section('meta_description', 'Conoce los servicios técnicos y soluciones agropecuarias que ofrecemos.')

@section('content')
    {{-- Header --}}
    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <nav class="text-xs font-medium text-emerald-200 flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a>
                <span>/</span>
                <span class="text-white">Servicios</span>
            </nav>

            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-harvest-300 mb-3">
                    <span class="w-8 h-0.5 bg-harvest-400 rounded-full"></span>
                    Soluciones Especializadas
                </p>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight" style="font-family: var(--font-display);">
                    Nuestros Servicios
                </h1>
                <p class="mt-3 text-emerald-100/90 text-sm sm:text-base leading-relaxed">
                    Acompañamos tu producción con asesoría técnica y servicios pensados para maximizar tus resultados en campo.
                </p>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($services->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/80 p-14 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Próximamente nuevos servicios</h2>
                <p class="text-sm text-slate-500 mt-1">Estamos actualizando nuestro catálogo de servicios técnicos.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center mt-5 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                    Explorar la tienda
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($services as $service)
                    <article class="group bg-white rounded-2xl border border-sand-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                        <a href="{{ route('services.show', $service->slug) }}" class="relative block aspect-[16/10] bg-slate-100 overflow-hidden">
                            @if ($service->featured_image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($service->featured_image) }}"
                                    alt="{{ $service->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-emerald-50 to-teal-100 flex items-center justify-center text-emerald-500">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63"/>
                                    </svg>
                                </div>
                            @endif

                            @if ($service->is_featured)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide bg-emerald-600 text-white shadow-xs">
                                    Destacado
                                </span>
                            @endif
                        </a>

                        <div class="p-6 flex-1 flex flex-col">
                            <h2 class="text-xl font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition" style="font-family: var(--font-display);">
                                <a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                            </h2>

                            @if ($service->summary)
                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $service->summary }}
                                </p>
                            @endif

                            <div class="mt-auto pt-5 flex items-center justify-between border-t border-slate-100 mt-5">
                                <a href="{{ route('services.show', $service->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                                    Ver detalle del servicio
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($services->hasPages())
                <div class="mt-12">
                    {{ $services->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
