@extends('layouts.public')

@section('title', 'Contacto')
@section('meta_description', 'Contáctanos para consultas técnicas, cotizaciones de insumos agrícolas o visitas a nuestra tienda.')

@section('content')
    {{-- Cabecera --}}
    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <nav class="text-xs font-medium text-emerald-200 flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a>
                <span>/</span>
                <span class="text-white">Contacto</span>
            </nav>

            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-harvest-300 mb-3">
                    <span class="w-8 h-0.5 bg-harvest-400 rounded-full"></span>
                    Estamos para ayudarte
                </p>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight" style="font-family: var(--font-display);">
                    Contáctanos
                </h1>
                <p class="mt-3 text-emerald-100/90 text-sm sm:text-base leading-relaxed">
                    ¿Tienes dudas sobre nuestros productos, precios al por mayor o necesitas asesoría técnica para tu cultivo? Escríbenos o visítanos.
                </p>
            </div>
        </div>
    </section>

    {{-- Contenido principal: Datos de contacto + Formulario --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Columna izquierda: Datos de contacto desde BD --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl border border-sand-200 p-6 sm:p-8 shadow-xs space-y-6">
                    <div>
                        <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-earth-600 mb-2">
                            <span class="w-8 h-0.5 bg-earth-600 rounded-full"></span>
                            Información directa
                        </p>
                        <h2 class="text-2xl font-bold text-slate-900" style="font-family: var(--font-display);">
                            Datos de contacto
                        </h2>
                    </div>

                    <div class="space-y-4">
                        @if ($storeWhatsapp)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Celular / WhatsApp</p>
                                    @if ($whatsappUrl)
                                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="text-base font-semibold text-slate-900 hover:text-emerald-700 transition">
                                            {{ $storeWhatsapp }}
                                        </a>
                                    @else
                                        <p class="text-base font-semibold text-slate-900">{{ $storeWhatsapp }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($storePhone && $storePhone !== $storeWhatsapp)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Teléfono</p>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $storePhone) }}" class="text-base font-semibold text-slate-900 hover:text-emerald-700 transition">
                                        {{ $storePhone }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($storeEmail)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Correo electrónico</p>
                                    <a href="mailto:{{ $storeEmail }}" class="text-base font-semibold text-slate-900 hover:text-emerald-700 transition break-all">
                                        {{ $storeEmail }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($storeAddress)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-earth-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Dirección de la tienda</p>
                                    <p class="text-base font-semibold text-slate-900 leading-snug">{{ $storeAddress }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($storeHours)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-earth-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Horario de atención</p>
                                    <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $storeHours }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (! empty($socialLinks))
                        <div class="pt-5 border-t border-sand-200">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Síguenos en redes</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($socialLinks as $name => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                       class="px-3.5 py-1.5 rounded-lg bg-sand-100 text-slate-700 text-xs font-semibold hover:bg-emerald-600 hover:text-white transition">
                                        {{ $name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                @if ($whatsappUrl)
                    <div class="rounded-2xl bg-emerald-950 p-6 text-white shadow-md">
                        <p class="text-xs font-bold uppercase tracking-wider text-harvest-400 mb-1.5">Respuesta inmediata</p>
                        <h3 class="text-lg font-bold" style="font-family: var(--font-display);">¿Prefieres hablar por WhatsApp?</h3>
                        <p class="mt-1.5 text-sm text-emerald-100/85 leading-relaxed">
                            Comunícate directo con un asesor técnico para cotizaciones rápidas o consultas en campo.
                        </p>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-4 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-500 transition">
                            Escribir por WhatsApp
                        </a>
                    </div>
                @endif
            </div>

            {{-- Columna derecha: Formulario de contacto --}}
            <div class="lg:col-span-7 bg-white rounded-3xl border border-sand-200 p-6 sm:p-8 lg:p-10 shadow-xs">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700 mb-2">
                    <span class="w-8 h-0.5 bg-emerald-600 rounded-full"></span>
                    Envíanos un mensaje
                </p>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900" style="font-family: var(--font-display);">
                    Formulario de contacto
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Completa los datos y nos pondremos en contacto contigo a la brevedad.
                </p>

                @if (session('contact_success'))
                    <div class="mt-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-start gap-3 text-emerald-900">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <p class="text-sm font-medium">{{ session('contact_success') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                    @csrf

                    {{-- Honeypot anti-spam --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Nombre completo <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Tu nombre y apellido"
                                class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50/40' : 'border-sand-200 bg-sand-50/60' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none transition"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Correo electrónico <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="tucorreo@ejemplo.com"
                                class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/40' : 'border-sand-200 bg-sand-50/60' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none transition"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Teléfono / WhatsApp
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="+591 70000000"
                                class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-400 bg-red-50/40' : 'border-sand-200 bg-sand-50/60' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none transition"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Asunto <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                required
                                placeholder="Ej. Cotización de fertilizantes"
                                class="w-full rounded-xl border {{ $errors->has('subject') ? 'border-red-400 bg-red-50/40' : 'border-sand-200 bg-sand-50/60' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none transition"
                            >
                            @error('subject')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Mensaje <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            placeholder="Cuéntanos en qué podemos ayudarte (tipo de cultivo, producto de interés, ubicación...)"
                            class="w-full rounded-xl border {{ $errors->has('message') ? 'border-red-400 bg-red-50/40' : 'border-sand-200 bg-sand-50/60' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none transition"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-sm transition cursor-pointer">
                            Enviar mensaje
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- Mapa de Google Maps --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="bg-white rounded-3xl border border-sand-200 overflow-hidden shadow-xs">
            <div class="px-6 sm:px-8 py-5 border-b border-sand-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900" style="font-family: var(--font-display);">
                        Encuéntranos en Google Maps
                    </h2>
                    @if ($storeAddress)
                        <p class="text-sm text-slate-500 mt-0.5">{{ $storeAddress }}</p>
                    @endif
                </div>
                <a href="{{ $mapExternalUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sand-100 text-slate-800 text-xs font-bold hover:bg-emerald-600 hover:text-white transition self-start sm:self-auto">
                    Abrir en Google Maps
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                </a>
            </div>

            <div class="w-full h-[360px] sm:h-[440px] bg-sand-100">
                <iframe
                    src="{{ $mapEmbedUrl }}"
                    title="Ubicación de {{ $storeName }} en Google Maps"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </section>
@endsection
