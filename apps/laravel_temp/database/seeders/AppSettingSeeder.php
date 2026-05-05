<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── App ──────────────────────────────────────────────────────
            [
                'key'   => 'app_name',
                'value' => 'BCServices AR',
                'type'  => 'string',
                'label' => 'Nome app',
                'group' => 'app',
            ],
            [
                'key'   => 'primary_color',
                'value' => '#3380E6',
                'type'  => 'color',
                'label' => 'Colore primario',
                'group' => 'app',
            ],
            [
                'key'   => 'secondary_color',
                'value' => '#1A1A2E',
                'type'  => 'color',
                'label' => 'Colore secondario',
                'group' => 'app',
            ],
            [
                'key'         => 'laravel_base_url',
                'value'       => 'http://127.0.0.1:8000',
                'type'        => 'url',
                'label'       => 'URL backend Laravel',
                'group'       => 'app',
                'description' => 'IP/porta del server Laravel raggiungibile dal device',
            ],

            // ── DetectImage ──────────────────────────────────────────────
            [
                'key'         => 'detect_image_url',
                'value'       => 'http://127.0.0.1:8001',
                'type'        => 'url',
                'label'       => 'URL DetectImage',
                'group'       => 'detection',
                'description' => 'Base URL del servizio DetectImage (FastAPI)',
            ],
            [
                'key'         => 'recognition_threshold',
                'value'       => '0.75',
                'type'        => 'float',
                'label'       => 'Soglia riconoscimento',
                'group'       => 'detection',
                'description' => 'Similarità minima per considerare un bene riconosciuto (0.0–1.0)',
            ],
            [
                'key'         => 'recognition_gray_zone',
                'value'       => '0.10',
                'type'        => 'float',
                'label'       => 'Zona grigia',
                'group'       => 'detection',
                'description' => 'Margine sotto la soglia per il dialogo "Forse è questo?"',
            ],
            [
                'key'         => 'recognition_top_k',
                'value'       => '5',
                'type'        => 'integer',
                'label'       => 'Risultati massimi (top-k)',
                'group'       => 'detection',
            ],
            [
                'key'         => 'recognition_max_image_size',
                'value'       => '640',
                'type'        => 'integer',
                'label'       => 'Dimensione max immagine query (px)',
                'group'       => 'detection',
            ],
        ];

        foreach ($settings as $data) {
            AppSetting::updateOrCreate(['key' => $data['key']], $data);
        }
    }
}
