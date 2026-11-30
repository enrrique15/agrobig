<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Identidad y Página de Inicio
            [
                'group' => 'general',
                'key' => 'store_name',
                'value' => 'Agrobig',
                'type' => 'string',
                'description' => 'Título o nombre público del sitio web',
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'home_description',
                'value' => 'Catálogo completo de insumos agrícolas, productos veterinarios y asesoramiento técnico con envíos a toda Bolivia.',
                'type' => 'string',
                'description' => 'Descripción exclusiva para la página de inicio (SEO y portada)',
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'store_slogan',
                'value' => 'Tu agropecuaria de confianza',
                'type' => 'string',
                'description' => 'Eslogan corto del negocio',
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'site_favicon',
                'value' => null,
                'type' => 'string',
                'description' => 'Favicon del sitio web en formato PNG 96x96',
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'site_logo',
                'value' => null,
                'type' => 'string',
                'description' => 'Logo principal del sitio web',
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'og_image',
                'value' => null,
                'type' => 'string',
                'description' => 'Imagen por defecto al compartir enlaces en redes sociales (Open Graph)',
                'is_public' => true,
            ],

            // Contacto y Ubicación
            [
                'group' => 'contact',
                'key' => 'store_email',
                'value' => 'contacto@agrobig.com',
                'type' => 'string',
                'description' => 'Correo electrónico de contacto',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'store_whatsapp',
                'value' => '+591 70000000',
                'type' => 'string',
                'description' => 'Número de celular o WhatsApp principal',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'store_phone',
                'value' => '+591 3 0000000',
                'type' => 'string',
                'description' => 'Teléfono fijo o secundario',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'store_address',
                'value' => 'Santa Cruz, Bolivia',
                'type' => 'string',
                'description' => 'Dirección física principal de la tienda',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'store_hours',
                'value' => 'Lunes a Viernes: 08:00 - 18:00 | Sábados: 08:30 - 12:30',
                'type' => 'string',
                'description' => 'Horario de atención al público',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'google_maps_url',
                'value' => null,
                'type' => 'string',
                'description' => 'Enlace de ubicación en Google Maps',
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'whatsapp_default_message',
                'value' => 'Hola, me comunico desde la web para solicitar información.',
                'type' => 'string',
                'description' => 'Mensaje predeterminado al iniciar chat por WhatsApp',
                'is_public' => true,
            ],

            // Redes Sociales
            [
                'group' => 'social',
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/agrobig',
                'type' => 'string',
                'description' => 'Enlace a página oficial de Facebook',
                'is_public' => true,
            ],
            [
                'group' => 'social',
                'key' => 'instagram_url',
                'value' => null,
                'type' => 'string',
                'description' => 'Enlace a perfil oficial de Instagram',
                'is_public' => true,
            ],
            [
                'group' => 'social',
                'key' => 'tiktok_url',
                'value' => null,
                'type' => 'string',
                'description' => 'Enlace a perfil oficial de TikTok',
                'is_public' => true,
            ],
            [
                'group' => 'social',
                'key' => 'youtube_url',
                'value' => null,
                'type' => 'string',
                'description' => 'Enlace a canal oficial de YouTube',
                'is_public' => true,
            ],
            [
                'group' => 'social',
                'key' => 'linkedin_url',
                'value' => null,
                'type' => 'string',
                'description' => 'Enlace a perfil oficial de LinkedIn',
                'is_public' => true,
            ],

            // SEO & Analítica
            [
                'group' => 'seo',
                'key' => 'home_meta_keywords',
                'value' => 'agropecuaria, insumos agrícolas, fertilizantes, semillas, Bolivia',
                'type' => 'string',
                'description' => 'Palabras clave SEO para la página de inicio',
                'is_public' => true,
            ],
            [
                'group' => 'seo',
                'key' => 'google_analytics_id',
                'value' => null,
                'type' => 'string',
                'description' => 'ID de medición de Google Analytics 4 (ej. G-XXXXXXXXXX)',
                'is_public' => true,
            ],

            // Localización y Moneda
            [
                'group' => 'localization',
                'key' => 'currency_code',
                'value' => 'BOB',
                'type' => 'string',
                'description' => 'Código de moneda ISO (BOB, USD, etc.)',
                'is_public' => true,
            ],
            [
                'group' => 'localization',
                'key' => 'currency_symbol',
                'value' => 'Bs.',
                'type' => 'string',
                'description' => 'Símbolo de la moneda para visualización',
                'is_public' => true,
            ],
            [
                'group' => 'localization',
                'key' => 'timezone',
                'value' => 'America/La_Paz',
                'type' => 'string',
                'description' => 'Zona horaria del negocio',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            StoreSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
