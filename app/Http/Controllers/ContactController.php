<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $storeName = (string) (StoreSetting::get('store_name') ?: config('app.name', 'Agrobig'));
        $storeEmail = (string) StoreSetting::get('store_email', '');
        $storeWhatsapp = (string) (StoreSetting::get('store_whatsapp') ?: StoreSetting::get('store_phone', ''));
        $storePhone = (string) StoreSetting::get('store_phone', '');
        $storeAddress = (string) StoreSetting::get('store_address', '');
        $storeHours = (string) StoreSetting::get('store_hours', '');
        $googleMapsUrl = (string) StoreSetting::get('google_maps_url', '');
        $whatsappDefaultMessage = (string) (StoreSetting::get('whatsapp_default_message') ?: 'Hola, me comunico desde la página de contacto para solicitar información.');

        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $storeWhatsapp) ?: '';
        $whatsappUrl = $cleanWhatsapp !== ''
            ? 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode($whatsappDefaultMessage)
            : null;

        $socialLinks = array_filter([
            'Facebook' => StoreSetting::get('facebook_url'),
            'Instagram' => StoreSetting::get('instagram_url'),
            'TikTok' => StoreSetting::get('tiktok_url'),
            'YouTube' => StoreSetting::get('youtube_url'),
            'LinkedIn' => StoreSetting::get('linkedin_url'),
        ]);

        $mapEmbedUrl = $this->resolveGoogleMapsEmbedUrl($googleMapsUrl, $storeAddress);
        $mapExternalUrl = $googleMapsUrl !== ''
            ? $googleMapsUrl
            : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($storeAddress ?: 'Santa Cruz de la Sierra, Bolivia');

        return view('contact', compact(
            'storeName',
            'storeEmail',
            'storeWhatsapp',
            'storePhone',
            'storeAddress',
            'storeHours',
            'whatsappUrl',
            'socialLinks',
            'mapEmbedUrl',
            'mapExternalUrl',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot anti-spam silencioso
        if ($request->filled('website')) {
            return redirect()
                ->route('contact.index')
                ->with('contact_success', '¡Gracias por escribirnos! Hemos recibido tu mensaje y nos pondremos en contacto contigo pronto.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Por favor ingresa tu nombre completo.',
            'email.required' => 'Por favor ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'subject.required' => 'Por favor indica el asunto de tu consulta.',
            'message.required' => 'Por favor escribe tu mensaje.',
            'message.min' => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        ContactMessage::create([
            ...$validated,
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('contact.index')
            ->with('contact_success', '¡Gracias por escribirnos! Hemos recibido tu mensaje y nuestro equipo te responderá muy pronto.');
    }

    protected function resolveGoogleMapsEmbedUrl(string $mapsUrl, string $address): string
    {
        $mapsUrl = trim($mapsUrl);

        if ($mapsUrl !== '' && str_contains($mapsUrl, 'google.com/maps/embed')) {
            return $mapsUrl;
        }

        if ($mapsUrl !== '') {
            // Extraer coordenadas @lat,lng si existen en la URL de Google Maps
            if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $mapsUrl, $matches)) {
                return 'https://www.google.com/maps?q=' . $matches[1] . ',' . $matches[2] . '&z=16&output=embed';
            }

            // Extraer parámetro ?q=... si existe
            $queryString = parse_url($mapsUrl, PHP_URL_QUERY);
            if (is_string($queryString)) {
                parse_str($queryString, $params);
                if (! empty($params['q']) && is_string($params['q'])) {
                    return 'https://www.google.com/maps?q=' . rawurlencode($params['q']) . '&z=16&output=embed';
                }
            }
        }

        $query = trim($address) !== '' ? $address : 'Santa Cruz de la Sierra, Bolivia';

        return 'https://www.google.com/maps?q=' . rawurlencode($query) . '&z=15&output=embed';
    }
}
