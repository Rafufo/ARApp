<?php

namespace Database\Seeders;

use App\Models\ArAnchor;
use App\Models\HistoricalPhase;
use App\Models\Hotspot;
use App\Models\Model3D;
use App\Models\Site;
use Illuminate\Database\Seeder;

class ArDemoSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::create([
            'name'              => 'Chiesa di San Francesco',
            'slug'              => 'chiesa-san-francesco',
            'short_description' => 'Complesso francescano medievale nel centro di Nocera Inferiore.',
            'description'       => 'La Chiesa di San Francesco è un importante monumento storico di Nocera Inferiore, con origini nel XIII secolo.',
            'city'              => 'Nocera Inferiore',
            'province'          => 'Salerno',
            'region'            => 'Campania',
            'country'           => 'Italia',
            'latitude'          => 40.7451234,
            'longitude'         => 14.6421234,
            'status'            => 'published',
            'sort_order'        => 0,
        ]);

        $phases = [
            [
                'title'        => 'Fase medievale',
                'slug'         => 'fase-medievale',
                'period_label' => 'XIII secolo',
                'year_from'    => 1200,
                'year_to'      => 1300,
                'description'  => 'Prima costruzione del complesso francescano.',
                'color'        => '#8B4513',
                'sort_order'   => 1,
                'status'       => 'published',
            ],
            [
                'title'        => 'Fase moderna',
                'slug'         => 'fase-moderna',
                'period_label' => 'XVIII secolo',
                'year_from'    => 1700,
                'year_to'      => 1800,
                'description'  => 'Ampliamenti e rifacimenti in stile barocco.',
                'color'        => '#DAA520',
                'sort_order'   => 2,
                'status'       => 'published',
            ],
            [
                'title'        => 'Stato attuale',
                'slug'         => 'stato-attuale',
                'period_label' => 'XXI secolo',
                'year_from'    => 2000,
                'year_to'      => null,
                'description'  => 'La chiesa come si presenta oggi dopo i restauri.',
                'color'        => '#4682B4',
                'sort_order'   => 3,
                'status'       => 'published',
            ],
        ];

        $createdPhases = [];
        foreach ($phases as $phaseData) {
            $createdPhases[] = $site->historicalPhases()->create($phaseData);
        }

        [$medievalPhase, $modernPhase, $currentPhase] = $createdPhases;

        $models = [];
        foreach ($createdPhases as $i => $phase) {
            $models[] = $site->models3d()->create([
                'historical_phase_id' => $phase->id,
                'title'               => "Ricostruzione 3D — {$phase->title}",
                'slug'                => "modello-3d-{$phase->slug}",
                'description'         => "Modello 3D placeholder per la {$phase->title}.",
                'file_glb'            => "placeholder/model_phase_{$phase->id}.glb",
                'file_usdz'           => "placeholder/model_phase_{$phase->id}.usdz",
                'thumbnail'           => "placeholder/thumb_phase_{$phase->id}.jpg",
                'version'             => '1.0.0',
                'default_opacity'     => 1.0,
                'scale_x'             => 1.0,
                'scale_y'             => 1.0,
                'scale_z'             => 1.0,
                'mobile_optimized'    => true,
                'status'              => 'published',
                'is_active'           => true,
                'sort_order'          => $i,
            ]);
        }

        $medievalModel = $models[0];

        ArAnchor::create([
            'site_id'             => $site->id,
            'historical_phase_id' => $medievalPhase->id,
            'model_3d_id'         => $medievalModel->id,
            'name'                => 'Portale principale',
            'anchor_type'         => 'image_marker',
            'marker_image'        => 'placeholder/marker_portale_medievale.jpg',
            'marker_width'        => 1.8,
            'marker_height'       => 2.4,
            'qr_value'            => 'chiesa-sf-portale-001',
            'position_x'          => 0,
            'position_y'          => 0,
            'position_z'          => 0,
            'rotation_x'          => 0,
            'rotation_y'          => 180,
            'rotation_z'          => 0,
            'scale_x'             => 1,
            'scale_y'             => 1,
            'scale_z'             => 1,
            'status'              => 'published',
            'is_active'           => true,
        ]);

        $hotspots = [
            [
                'title'       => 'Portale gotico',
                'description' => 'Il portale principale in stile gotico risalente al XIII secolo, con decorazioni floréali.',
                'position_x'  => 0.0,
                'position_y'  => 1.4,
                'position_z'  => 0.0,
                'icon'        => 'info',
                'media_type'  => 'image',
                'media_url'   => 'placeholder/portale_gotico.jpg',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Affresco absidale',
                'description' => 'Ciclo di affreschi trecenteschi raffiguranti scene della vita di San Francesco.',
                'position_x'  => -0.5,
                'position_y'  => 2.0,
                'position_z'  => -1.0,
                'icon'        => 'art',
                'media_type'  => 'image',
                'media_url'   => 'placeholder/affresco_absidale.jpg',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Campanile medievale',
                'description' => 'Il campanile originale del XIII secolo, poi modificato nel XVIII.',
                'position_x'  => 1.2,
                'position_y'  => 3.0,
                'position_z'  => 0.5,
                'icon'        => 'location',
                'media_type'  => 'audio',
                'media_url'   => 'placeholder/audio_campanile.mp3',
                'sort_order'  => 3,
            ],
        ];

        foreach ($hotspots as $hsData) {
            Hotspot::create(array_merge($hsData, [
                'site_id'             => $site->id,
                'historical_phase_id' => $medievalPhase->id,
                'model_3d_id'         => $medievalModel->id,
                'status'              => 'published',
                'is_active'           => true,
            ]));
        }
    }
}
