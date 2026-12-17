<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
    $storeName = \App\Models\StoreSetting::get('store_name') ?: config('app.name', 'Agrobig');
    $storeSlogan = \App\Models\StoreSetting::get('store_slogan') ?: 'Tu aliado agropecuario de confianza';
    $storeEmail = \App\Models\StoreSetting::get('store_email') ?: 'contacto@agrobig.com';
    $storeWhatsapp = \App\Models\StoreSetting::get('store_whatsapp') ?: \App\Models\StoreSetting::get('store_phone', '+591 70000000');
    $storePhone = \App\Models\StoreSetting::get('store_phone');
    $storeAddress = \App\Models\StoreSetting::get('store_address');
    $storeHours = \App\Models\StoreSetting::get('store_hours');
    $googleMapsUrl = \App\Models\StoreSetting::get('google_maps_url');
    $whatsappDefaultMessage = \App\Models\StoreSetting::get('whatsapp_default_message') ?: 'Hola, me comunico desde la web para solicitar información.';
    $cleanWhatsapp = preg_replace('/[^0-9]/', '', (string) $storeWhatsapp) ?: '59170000000';
    $whatsappHref = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode((string) $whatsappDefaultMessage);

    $siteFavicon = \App\Models\StoreSetting::get('site_favicon');
    $siteLogo = \App\Models\StoreSetting::get('site_logo');
    $defaultOgImage = \App\Models\StoreSetting::get('og_image');
    $gaId = \App\Models\StoreSetting::get('google_analytics_id');

    $socialLinks = array_filter([
    'facebook' => \App\Models\StoreSetting::get('facebook_url'),
    'instagram' => \App\Models\StoreSetting::get('instagram_url'),
    'tiktok' => \App\Models\StoreSetting::get('tiktok_url'),
    'youtube' => \App\Models\StoreSetting::get('youtube_url'),
    'linkedin' => \App\Models\StoreSetting::get('linkedin_url'),
    ]);

    $navProductCategories = \App\Models\Category::forProducts()
        ->active()
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get(['id', 'name', 'slug', 'sort_order']);
    @endphp

    <title>@yield('title', $storeName) | {{ $storeName }}</title>
    <meta name="description" content="@yield('meta_description', $storeSlogan)">
    @hasSection('meta_keywords')
    <meta name="keywords" content="@yield('meta_keywords')">
    @endif

    @if ($siteFavicon)
    <link rel="icon" type="image/png" sizes="96x96" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteFavicon) }}">
    @endif

    @if ($defaultOgImage)
    <meta property="og:image" content="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($defaultOgImage) }}">
    @endif

    @yield('meta_extra')

    @if ($gaId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', @js($gaId));
    </script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen flex flex-col bg-sand-50 text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">
    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-sand-200 bg-white/95 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @if ($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteLogo) }}"
                        alt="{{ $storeName }}"
                        class="h-10 w-auto object-contain">
                    @else
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-500 text-white flex items-center justify-center font-bold text-lg shadow-sm shadow-emerald-600/20 group-hover:scale-105 transition">
                        {{ strtoupper(mb_substr($storeName, 0, 1)) }}
                    </span>
                    @endif
                    <div class="leading-tight">
                        <span class="block font-bold text-slate-900 text-lg tracking-tight" style="font-family: var(--font-display);">
                            {{ $storeName }}
                        </span>
                        <span class="hidden sm:block text-xs text-slate-500">{{ $storeSlogan }}</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('home') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Inicio
                    </a>
                    <a href="{{ route('about') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Nosotros
                    </a>
                    <div class="relative group">
                        <a href="{{ route('shop.index') }}"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('shop.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <span>Productos</span>
                            @if ($navProductCategories->isNotEmpty())
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            @endif
                        </a>

                        @if ($navProductCategories->isNotEmpty())
                            <div class="invisible opacity-0 translate-y-1 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 group-focus-within:visible group-focus-within:opacity-100 group-focus-within:translate-y-0 transition-all duration-150 absolute left-0 top-full pt-2 w-64 z-50">
                                <div class="bg-white rounded-2xl border border-sand-200 shadow-lg shadow-slate-900/10 py-2 overflow-hidden">
                                    <a href="{{ route('shop.index') }}"
                                        class="flex items-center justify-between px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('shop.index') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-800 hover:bg-sand-50 hover:text-emerald-700' }}">
                                        <span>Todos los productos</span>
                                        <span class="text-xs text-slate-400">&rarr;</span>
                                    </a>
                                    <div class="my-1 border-t border-sand-200"></div>
                                    <div class="max-h-72 overflow-y-auto">
                                        @foreach ($navProductCategories as $navCategory)
                                            @php
                                                $isCurrentCat = request()->routeIs('shop.category') && request()->route('slug') === $navCategory->slug;
                                            @endphp
                                            <a href="{{ route('shop.category', $navCategory->slug) }}"
                                                class="block px-4 py-2 text-sm transition {{ $isCurrentCat ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-sand-50 hover:text-emerald-700' }}">
                                                {{ $navCategory->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('services.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('services.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Servicios
                    </a>
                    <a href="{{ route('blog.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('blog.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Blog
                    </a>
                    <a href="{{ route('contact.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('contact.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Contacto
                    </a>
                    <a href="{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer"
                        class="ml-1 inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm shadow-emerald-600/20 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.9-9.89 9.9Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z" />
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                </nav>

                {{-- Botón menú móvil --}}
                <button type="button" id="mobile-menu-toggle" aria-label="Abrir menú"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            {{-- Menú móvil desplegable --}}
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Inicio</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Nosotros</a>
                <div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('shop.index') }}" class="flex-1 block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('shop.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Productos</a>
                        @if ($navProductCategories->isNotEmpty())
                            <button type="button" id="mobile-products-toggle" aria-label="Mostrar categorías de productos"
                                class="p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                                <svg id="mobile-products-chevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            </button>
                        @endif
                    </div>
                    @if ($navProductCategories->isNotEmpty())
                        <div id="mobile-products-submenu" class="hidden pl-4 mt-1 space-y-0.5 border-l-2 border-sand-200 ml-3">
                            <a href="{{ route('shop.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-sand-50">
                                Todos los productos
                            </a>
                            @foreach ($navProductCategories as $navCategory)
                                <a href="{{ route('shop.category', $navCategory->slug) }}"
                                    class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('shop.category') && request()->route('slug') === $navCategory->slug ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-sand-50' }}">
                                    {{ $navCategory->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('services.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Servicios</a>
                <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('blog.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Blog</a>
                <a href="{{ route('contact.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('contact.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">Contacto</a>
                <a href="{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer"
                    class="mt-2 block text-center px-3 py-2.5 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700">
                    Consultar por WhatsApp
                </a>
            </div>
        </div>
    </header>

    {{-- Main content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer en verde bosque oscuro --}}
    <footer class="mt-16 bg-emerald-950 text-emerald-100/85">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Marca y redes --}}
                <div class="md:col-span-4 space-y-3.5">
                    <p class="font-bold text-white text-xl tracking-tight" style="font-family: var(--font-display);">{{ $storeName }}</p>
                    <p class="text-sm text-emerald-100/75 leading-relaxed">{{ $storeSlogan }}</p>

                    @if (! empty($socialLinks))
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        @foreach ($socialLinks as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white/10 text-white text-xs font-semibold border border-white/10 hover:bg-harvest-500 hover:text-emerald-950 hover:border-harvest-400 transition capitalize">
                            {{ $network }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Enlaces --}}
                <div class="md:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-harvest-400 mb-4">Navegación</h3>
                    <ul class="space-y-2.5 text-sm text-emerald-100/80">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Inicio</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Nosotros</a></li>
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">Tienda</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Servicios</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-white transition">Contacto</a></li>
                    </ul>
                </div>

                {{-- Contacto, dirección y horario --}}
                <div class="md:col-span-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-harvest-400 mb-4">Contacto y Ubicación</h3>
                    <ul class="space-y-2.5 text-sm text-emerald-100/80">
                        @if ($storeEmail)
                        <li>
                            <span class="text-emerald-300/80 font-medium">Correo:</span>
                            <a href="mailto:{{ $storeEmail }}" class="hover:text-white transition">{{ $storeEmail }}</a>
                        </li>
                        @endif
                        @if ($storeWhatsapp)
                        <li>
                            <span class="text-emerald-300/80 font-medium">WhatsApp:</span>
                            <a href="{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">{{ $storeWhatsapp }}</a>
                        </li>
                        @endif
                        @if ($storePhone && $storePhone !== $storeWhatsapp)
                        <li>
                            <span class="text-emerald-300/80 font-medium">Teléfono:</span>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $storePhone) }}" class="hover:text-white transition">{{ $storePhone }}</a>
                        </li>
                        @endif
                        @if ($storeAddress)
                        <li>
                            <span class="text-emerald-300/80 font-medium">Dirección:</span>
                            @if ($googleMapsUrl)
                            <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-white underline decoration-harvest-400/70 underline-offset-3 transition">{{ $storeAddress }}</a>
                            @else
                            <span>{{ $storeAddress }}</span>
                            @endif
                        </li>
                        @endif
                        @if ($storeHours)
                        <li>
                            <span class="text-emerald-300/80 font-medium">Horario:</span>
                            <span>{{ $storeHours }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 text-xs text-emerald-200/60 flex flex-col sm:flex-row justify-between gap-2">
                <span>&copy; {{ date('Y') }} {{ $storeName }}. Todos los derechos reservados.</span>
                <span>Nutrición vegetal equilibrada y tecnología agrícola en Bolivia.</span>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
        document.getElementById('mobile-products-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-products-submenu')?.classList.toggle('hidden');
            document.getElementById('mobile-products-chevron')?.classList.toggle('rotate-180');
        });
    </script>
    @stack('scripts')
</body>

</html>