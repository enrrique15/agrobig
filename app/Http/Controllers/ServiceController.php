<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\StoreSetting;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::active()
            ->ordered()
            ->paginate(9);

        return view('services.index', compact('services'));
    }

    public function show(string $slug): View
    {
        $service = Service::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherServices = Service::active()
            ->where('id', '!=', $service->id)
            ->ordered()
            ->limit(4)
            ->get();

        $storePhone = (string) (StoreSetting::get('store_whatsapp') ?: StoreSetting::get('store_phone', '+591 70000000'));
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $storePhone) ?: '59170000000';

        $whatsappMessage = sprintf(
            "Hola, me gustaría solicitar información sobre el servicio *%s*.\nEnlace: %s",
            $service->title,
            route('services.show', $service->slug)
        );

        $whatsappUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode($whatsappMessage);

        return view('services.show', compact('service', 'otherServices', 'whatsappUrl'));
    }
}
