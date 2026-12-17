@extends('layouts.public')

@section('title', 'Sobre Nosotros')
@section('meta_description', 'Conoce la historia, misión, visión, valores, equipo y políticas de seguridad, salud y medio ambiente de AgroBig DATA S.R.L.')

@section('content')
@php
$storeWhatsapp = \App\Models\StoreSetting::get('store_whatsapp') ?: \App\Models\StoreSetting::get('store_phone', '+591 70000000');
$cleanWhatsapp = preg_replace('/[^0-9]/', '', (string) $storeWhatsapp) ?: '59170000000';
$whatsappUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode('Hola, me gustaría conocer más sobre AgroBig DATA S.R.L.');

$policiesImage = asset('images/politicas-de-seguridad.webp');

$values = [
[
'title' => 'Innovación',
'description' => 'Buscamos constantemente nuevas soluciones tecnológicas que impulsen la eficiencia y sostenibilidad del sector agropecuario.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />',
],
[
'title' => 'Compromiso con el productor',
'description' => 'Trabajamos de la mano con los agricultores para ofrecer herramientas que realmente generen valor y resultados en el campo.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
],
[
'title' => 'Sostenibilidad',
'description' => 'Promovemos un uso responsable de los recursos naturales mediante el análisis inteligente de datos.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
],
[
'title' => 'Confianza y transparencia',
'description' => 'Garantizamos información precisa y confiable para apoyar decisiones estratégicas y fortalecer relaciones duraderas con nuestros clientes.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />',
],
[
'title' => 'Excelencia tecnológica',
'description' => 'Apostamos por la calidad y la precisión en cada producto y servicio que ofrecemos.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />',
],
[
'title' => 'Adaptabilidad',
'description' => 'Entendemos que cada campo es distinto; por eso personalizamos nuestras soluciones según las necesidades de cada cliente.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />',
],
[
'title' => 'Trabajo colaborativo',
'description' => 'Creemos en la sinergia entre tecnología, conocimiento y experiencia agrícola para generar un impacto positivo.',
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
],
];
@endphp

{{-- 1. Hero ¿Quiénes somos? --}}
<section class="relative overflow-hidden bg-slate-950 text-white">
    <img
        src="{{ asset('images/sobre-nosotros-agrobig.webp') }}"
        alt="Sobre Nosotros - AgroBig DATA S.R.L."
        class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/60 to-slate-950/35"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
        <nav class="text-xs font-medium text-emerald-200 flex items-center gap-2 mb-5">
            <a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a>
            <span>/</span>
            <span class="text-white">Nosotros</span>
        </nav>

        <div class="max-w-3xl">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-harvest-300 mb-4">
                <span class="w-8 h-0.5 bg-harvest-400 rounded-full"></span>
                AgroBig DATA S.R.L.
            </p>

            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-tight" style="font-family: var(--font-display);">
                ¿Quiénes somos?
            </h1>

            <p class="mt-5 text-base sm:text-xl text-slate-100 leading-relaxed">
                A través de una <strong class="text-white font-bold underline decoration-harvest-400 decoration-2 underline-offset-4">NUTRICIÓN EQUILIBRADA</strong>, nuestros fertilizantes y bioestimulantes tienen la misión de nutrir los cultivos que alimentarán a la creciente población mundial.
            </p>
        </div>
    </div>
</section>

{{-- 2. Historia, Misión y Visión + Video vertical --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        {{-- Columna izquierda: Historia + Misión + Visión --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="space-y-5">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-earth-600">
                    <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
                    Nuestra Historia
                </p>

                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight" style="font-family: var(--font-display);">
                    La empresa que da vida a AgroBig DATA
                </h2>

                <p class="text-base text-slate-600 leading-relaxed">
                    <strong class="text-slate-800">AgroBig DATA S.R.L.</strong> se fundó el <strong class="text-slate-800">21 de mayo del año 2021</strong>, por los señores <strong class="text-slate-800">Carlos Javier Montaño Avalos</strong> y <strong class="text-slate-800">Guadalupe Avalos Montaño</strong>, ambos de nacionalidad boliviana.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-1">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                        <span class="block text-xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">21 May 2021</span>
                        <span class="text-xs text-slate-500">Fundación S.R.L.</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                        <span class="block text-xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">100%</span>
                        <span class="text-xs text-slate-500">Capital boliviano</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1 bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                        <span class="block text-xl font-extrabold text-emerald-700" style="font-family: var(--font-display);">+350</span>
                        <span class="text-xs text-slate-500">Productores apoyados</span>
                    </div>
                </div>
            </div>

            {{-- Misión --}}
            <div class="bg-white rounded-2xl border border-sand-200 p-6 sm:p-7 shadow-xs hover:shadow-md transition">
                <div class="flex items-center gap-3.5 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900" style="font-family: var(--font-display);">Misión</h3>
                </div>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Somos una empresa boliviana formuladora y comercializadora de soluciones nutricionales agrícolas, impulsadas por el mejoramiento continuo, el análisis de suelos, la innovación en formulación y la educación agrícola, con el propósito de mejorar la fertilidad del suelo, nutrir los cultivos y maximizar la productividad del agricultor boliviano.
                </p>
            </div>

            {{-- Visión --}}
            <div class="bg-white rounded-2xl border border-sand-200 p-6 sm:p-7 shadow-xs hover:shadow-md transition">
                <div class="flex items-center gap-3.5 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-earth-600 text-white flex items-center justify-center shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900" style="font-family: var(--font-display);">Visión</h3>
                </div>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Ser la empresa boliviana referente en fertilización, análisis de suelos e innovación agrícola, reconocida por su calidad constante, mejoramiento continuo y compromiso con una agricultura más técnica, productiva y sostenible, fortaleciendo al productor boliviano y contribuyendo a la seguridad alimentaria del país.
                </p>
            </div>
        </div>

        {{-- Columna derecha: Video vertical (9:16) --}}
        <div class="lg:col-span-5 lg:sticky lg:top-24">
            <div class="relative max-w-sm lg:max-w-md mx-auto">
                <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-lg bg-slate-950 aspect-[9/16]">
                    <video
                        class="w-full h-full object-cover"
                        autoplay
                        loop
                        muted
                        playsinline
                        controls
                        preload="metadata">
                        <source src="{{ asset('videos/tomate.webm') }}" type="video/webm">
                        Tu navegador no soporta la reproducción de video.
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. Lema y Valores --}}
<section class="bg-sand-100/80 border-y border-sand-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <p class="inline-flex items-center justify-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-earth-600">
                <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
                Nuestros Valores
                <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
            </p>
            <h2 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight" style="font-family: var(--font-display);">
                Cultivamos conocimiento, cosechamos productividad, mejoramos vidas
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($values as $index => $value)
            <div class="rounded-2xl bg-white border border-sand-200 p-6 shadow-xs hover:border-emerald-300 hover:shadow-md transition {{ $index === 6 ? 'sm:col-span-2 lg:col-span-3 lg:max-w-xl lg:mx-auto w-full' : '' }}">
                <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center mb-4 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $value['icon'] !!}
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900" style="font-family: var(--font-display);">
                    {{ $value['title'] }}
                </h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    {{ $value['description'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Nuestro equipo --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Talento Humano</span>
        <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight" style="font-family: var(--font-display);">
            Nuestro equipo
        </h2>
        <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
            Un equipo multidisciplinario de profesionales e ingenieros agrónomos comprometidos con acompañar cada etapa de tu producción en campo.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ([
        ['src' => asset('images/nuestro-equipo.webp'), 'alt' => 'Nuestro equipo - AgroBig DATA S.R.L.'],
        ['src' => asset('images/equipo1.jpg'), 'alt' => 'Equipo técnico en campo - AgroBig DATA S.R.L.'],
        ['src' => asset('images/equipo2.jpg'), 'alt' => 'Asesoramiento agrícola - AgroBig DATA S.R.L.'],
        ] as $teamPhoto)
        <div class="group rounded-3xl overflow-hidden border border-slate-200/80 shadow-md bg-slate-200 aspect-[4/3]">
            <img
                src="{{ $teamPhoto['src'] }}"
                alt="{{ $teamPhoto['alt'] }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        </div>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0">
                CM
            </div>
            <div>
                <h3 class="font-bold text-slate-900 text-base">Carlos Javier Montaño Avalos</h3>
                <p class="text-xs font-semibold text-emerald-700">Socio Fundador</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0">
                GA
            </div>
            <div>
                <h3 class="font-bold text-slate-900 text-base">Guadalupe Avalos Montaño</h3>
                <p class="text-xs font-semibold text-emerald-700">Socia Fundadora</p>
            </div>
        </div>
    </div>
</section>

{{-- 6. Políticas de Seguridad, Salud y Medio Ambiente --}}
<section class="bg-white border-t border-slate-200/80 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6 order-2 lg:order-1">
                <div class="relative rounded-3xl overflow-hidden border border-slate-200/80 shadow-md bg-slate-100 aspect-[4/3]">
                    <img
                        src="{{ $policiesImage }}"
                        alt="Políticas de Seguridad, Salud y Medio Ambiente"
                        loading="lazy"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2 space-y-5">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">
                    <span class="w-8 h-0.5 bg-emerald-600 rounded-full"></span>
                    Certificaciones y Cumplimiento
                </p>

                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight" style="font-family: var(--font-display);">
                    Políticas de Seguridad, Salud y Medio Ambiente
                </h2>

                <p class="text-base text-slate-600 leading-relaxed">
                    En AgroBig DATA contamos con certificaciones y licencias que respaldan la calidad, seguridad y cumplimiento de todos nuestros procesos.
                </p>

                <p class="text-base text-slate-600 leading-relaxed">
                    Cada uno de nuestros productos y servicios está desarrollado bajo estándares que garantizan confiabilidad, innovación y excelencia en el sector agropecuario.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100 text-xs font-semibold text-emerald-900">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        Calidad certificada
                    </div>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100 text-xs font-semibold text-emerald-900">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        Seguridad y salud
                    </div>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100 text-xs font-semibold text-emerald-900">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        Medio ambiente
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. Cita de cierre + CTA --}}
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white py-16 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <blockquote class="text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight leading-snug text-white" style="font-family: var(--font-display);">
            &raquo; Nos comprometemos con cada desafío como si fuera nuestro, porque tu confianza es nuestro mayor propósito. &laquo;
        </blockquote>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <a href="{{ route('shop.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-md transition">
                Explorar la Tienda
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0-5 5m5-5H6" />
                </svg>
            </a>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 text-white font-semibold text-sm border border-white/20 hover:bg-white/20 transition">
                Contáctanos por WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection