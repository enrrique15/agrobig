<?php

namespace App\Filament\Pages;

use App\Models\StoreSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Configuración del Sitio';

    protected static ?string $title = 'Configuración del Sitio';

    protected static ?string $slug = 'configuracion-sitio';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.manage-site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    /**
     * Mapa de claves de configuración con su grupo y descripción.
     *
     * @var array<string, array{group: string, description: string}>
     */
    protected const SETTING_DEFINITIONS = [
        // Identidad y Página de Inicio
        'store_name' => ['group' => 'general', 'description' => 'Título o nombre público del sitio web'],
        'home_description' => ['group' => 'general', 'description' => 'Descripción exclusiva para la página de inicio'],
        'store_slogan' => ['group' => 'general', 'description' => 'Eslogan corto del negocio'],
        'site_favicon' => ['group' => 'general', 'description' => 'Favicon del sitio web en PNG 96x96'],
        'site_logo' => ['group' => 'general', 'description' => 'Logo principal del sitio web'],
        'og_image' => ['group' => 'general', 'description' => 'Imagen Open Graph por defecto para redes sociales'],

        // Contacto y Ubicación
        'store_email' => ['group' => 'contact', 'description' => 'Correo electrónico de contacto'],
        'store_whatsapp' => ['group' => 'contact', 'description' => 'Número de celular o WhatsApp principal'],
        'store_phone' => ['group' => 'contact', 'description' => 'Teléfono fijo o secundario'],
        'store_address' => ['group' => 'contact', 'description' => 'Dirección física de la tienda'],
        'store_hours' => ['group' => 'contact', 'description' => 'Horario de atención al público'],
        'google_maps_url' => ['group' => 'contact', 'description' => 'Enlace de ubicación en Google Maps'],
        'whatsapp_default_message' => ['group' => 'contact', 'description' => 'Mensaje predeterminado al escribir por WhatsApp'],

        // Redes Sociales
        'facebook_url' => ['group' => 'social', 'description' => 'Enlace a Facebook'],
        'instagram_url' => ['group' => 'social', 'description' => 'Enlace a Instagram'],
        'tiktok_url' => ['group' => 'social', 'description' => 'Enlace a TikTok'],
        'youtube_url' => ['group' => 'social', 'description' => 'Enlace a YouTube'],
        'linkedin_url' => ['group' => 'social', 'description' => 'Enlace a LinkedIn'],

        // SEO y Analítica
        'home_meta_keywords' => ['group' => 'seo', 'description' => 'Palabras clave SEO para la página de inicio'],
        'google_analytics_id' => ['group' => 'seo', 'description' => 'ID de Google Analytics 4 (G-XXXXXXXXXX)'],
    ];

    public function mount(): void
    {
        $state = [];

        foreach (array_keys(self::SETTING_DEFINITIONS) as $key) {
            $value = StoreSetting::get($key);
            $state[$key] = $value === '' ? null : $value;
        }

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Identidad y Página de Inicio')
                    ->description('Configuración principal del sitio web y metadatos exclusivos de la página de inicio.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('store_name')
                            ->label('Título del sitio web')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('store_slogan')
                            ->label('Eslogan corto')
                            ->maxLength(160),
                        Textarea::make('home_description')
                            ->label('Descripción (solo página de inicio)')
                            ->helperText('Se mostrará únicamente en la portada y meta descripción de la página de inicio.')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        FileUpload::make('site_favicon')
                            ->label('Favicon (PNG 96×96 px)')
                            ->disk('public')
                            ->directory('settings')
                            ->acceptedFileTypes(['image/png'])
                            ->rules(['image', 'mimes:png', 'dimensions:width=96,height=96'])
                            ->imagePreviewHeight('96')
                            ->helperText('Sube una imagen PNG de exactamente 96×96 píxeles.'),
                        FileUpload::make('site_logo')
                            ->label('Logo del sitio (opcional)')
                            ->disk('public')
                            ->directory('settings')
                            ->image()
                            ->imagePreviewHeight('96')
                            ->helperText('PNG o WebP transparente recomendado para la barra de navegación.'),
                        FileUpload::make('og_image')
                            ->label('Imagen Open Graph (redes sociales)')
                            ->disk('public')
                            ->directory('settings')
                            ->image()
                            ->helperText('Imagen por defecto al compartir el sitio en WhatsApp o Facebook (1200×630 px recomendado).')
                            ->columnSpanFull(),
                    ]),

                Section::make('Datos de Contacto y Ubicación')
                    ->description('Información de atención al cliente visible en la web y enlaces directos de WhatsApp.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('store_email')
                            ->label('Correo electrónico')
                            ->email()
                            ->maxLength(160),
                        TextInput::make('store_whatsapp')
                            ->label('Celular / WhatsApp')
                            ->placeholder('+591 70000000')
                            ->helperText('Número principal usado en los botones de consulta por WhatsApp.')
                            ->maxLength(40),
                        TextInput::make('store_phone')
                            ->label('Teléfono fijo / secundario')
                            ->placeholder('+591 3 0000000')
                            ->maxLength(40),
                        TextInput::make('store_hours')
                            ->label('Horario de atención')
                            ->placeholder('Lunes a Viernes: 08:00 - 18:00 | Sábados: 08:30 - 12:30')
                            ->maxLength(255),
                        Textarea::make('store_address')
                            ->label('Dirección de la tienda')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        TextInput::make('google_maps_url')
                            ->label('Enlace de Google Maps')
                            ->url()
                            ->placeholder('https://maps.google.com/?q=...')
                            ->maxLength(500),
                        TextInput::make('whatsapp_default_message')
                            ->label('Mensaje predeterminado de WhatsApp')
                            ->placeholder('Hola, me comunico desde la web para solicitar información.')
                            ->maxLength(255),
                    ]),

                Section::make('Redes Sociales')
                    ->description('Deja vacío cualquier enlace que no desees mostrar en el sitio público.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label('Facebook')
                            ->url()
                            ->placeholder('https://facebook.com/tu-pagina')
                            ->maxLength(255),
                        TextInput::make('instagram_url')
                            ->label('Instagram')
                            ->url()
                            ->placeholder('https://instagram.com/tu-cuenta')
                            ->maxLength(255),
                        TextInput::make('tiktok_url')
                            ->label('TikTok')
                            ->url()
                            ->placeholder('https://tiktok.com/@tu-cuenta')
                            ->maxLength(255),
                        TextInput::make('youtube_url')
                            ->label('YouTube')
                            ->url()
                            ->placeholder('https://youtube.com/@tu-canal')
                            ->maxLength(255),
                        TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->url()
                            ->placeholder('https://linkedin.com/company/tu-empresa')
                            ->maxLength(255),
                    ]),

                Section::make('SEO y Analítica')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('home_meta_keywords')
                            ->label('Palabras clave de inicio (SEO)')
                            ->placeholder('agropecuaria, insumos agrícolas, fertilizantes...')
                            ->maxLength(255),
                        TextInput::make('google_analytics_id')
                            ->label('ID de Google Analytics (GA4)')
                            ->placeholder('G-XXXXXXXXXX')
                            ->maxLength(40),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (self::SETTING_DEFINITIONS as $key => $meta) {
            $value = $state[$key] ?? null;

            StoreSetting::set(
                key: $key,
                value: $value ?? '',
                type: 'string',
                group: $meta['group'],
                description: $meta['description'],
                isPublic: true,
            );
        }

        Notification::make()
            ->title('Configuración guardada')
            ->body('Los cambios del sitio web se han actualizado correctamente.')
            ->success()
            ->send();
    }
}
