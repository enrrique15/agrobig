@extends('layouts.public')

@section('title', $service->seo_title)
@section('meta_description', $service->seo_description)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        {{-- Breadcrumb --}}
        <nav class="text-xs font-medium text-slate-500 flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition">Inicio</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-emerald-700 transition">Servicios</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $service->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Contenido del servicio --}}
            <article class="lg:col-span-8 bg-white rounded-3xl border border-sand-200 shadow-xs p-6 sm:p-8 lg:p-10">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-earth-600 mb-3">
                    <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
                    Servicio Especializado
                </p>
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight" style="font-family: var(--font-display);">
                    {{ $service->title }}
                </h1>

                @if ($service->summary)
                    <p class="mt-3 text-base sm:text-lg text-slate-500 leading-relaxed">
                        {{ $service->summary }}
                    </p>
                @endif

                @if ($service->featured_image)
                    <div class="mt-6 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/60">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($service->featured_image) }}"
                            alt="{{ $service->title }}"
                            class="w-full max-h-[460px] object-cover"
                        >
                    </div>
                @endif

                @if ($service->content)
                    <div class="mt-8 rich-content">
                        {!! $service->content !!}
                    </div>
                @endif

                @if (! empty($service->gallery))
                    <div class="mt-10 pt-8 border-t border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900 mb-4" style="font-family: var(--font-display);">Galería</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($service->gallery as $galleryImage)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galleryImage) }}" target="_blank" rel="noopener noreferrer"
                                   class="block rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-50">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galleryImage) }}"
                                        alt="{{ $service->title }}"
                                        loading="lazy"
                                        class="w-full h-56 object-cover hover:scale-105 transition duration-500"
                                    >
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            {{-- Sidebar: Consultar por WhatsApp + Otros servicios --}}
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                <div class="rounded-2xl bg-emerald-950 p-6 text-white shadow-md">
                    <p class="text-xs font-bold uppercase tracking-wider text-harvest-400 mb-1.5">Atención directa</p>
                    <h2 class="text-lg font-bold" style="font-family: var(--font-display);">¿Te interesa este servicio?</h2>
                    <p class="mt-2 text-sm text-emerald-100/85 leading-relaxed">
                        Escríbenos directamente por WhatsApp para recibir asesoramiento y cotización personalizada.
                    </p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                       class="mt-5 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-500 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z"/>
                        </svg>
                        Consultar por WhatsApp
                    </a>
                </div>

                @if ($otherServices->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-sand-200 p-5 shadow-xs">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-earth-600 mb-3">Otros servicios</h3>
                        <ul class="space-y-1">
                            @foreach ($otherServices as $other)
                                <li>
                                    <a href="{{ route('services.show', $other->slug) }}"
                                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium transition">
                                        <span class="truncate">{{ $other->title }}</span>
                                        <span class="text-slate-400">&rarr;</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
