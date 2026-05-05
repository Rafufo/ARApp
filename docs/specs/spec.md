# CLAUDE CODE SPEC — Backend AR Beni Culturali

## Modalità di lavoro richiesta

Lavora per step incrementali. Non generare spiegazioni lunghe. Produci codice funzionante, file completi e modifiche coerenti.

Obiettivo: creare un backend Laravel per gestire siti culturali, fasi storiche, modelli 3D, ancoraggi AR, hotspot e API pubbliche per una app mobile AR.

Stack:

* Laravel
* MySQL/MariaDB
* Storage Laravel pubblico
* Blade admin minimale
* API JSON pubbliche

Regola importante: le API pubbliche devono restituire solo contenuti con `status = published` e, dove presente, `is_active = 1`.

---

# STEP 1 — Migration database

Genera migration per queste tabelle:

```text
sites
historical_phases
models_3d
ar_anchors
hotspots
media
model_versions
```

## Tabella `sites`

Campi:

```text
id
uuid nullable
name string required
slug string unique required
short_description text nullable
description longText nullable
historical_notes longText nullable
address string nullable
city string nullable
province string nullable
region string nullable
country string default Italia
latitude decimal(10,7) nullable
longitude decimal(10,7) nullable
altitude decimal(10,2) nullable
cover_image string nullable
status enum draft,published,archived default draft
sort_order integer default 0
created_by unsignedBigInteger nullable
updated_by unsignedBigInteger nullable
timestamps
```

## Tabella `historical_phases`

```text
id
site_id foreign cascade
title string required
slug string nullable
period_label string nullable
year_from integer nullable
year_to integer nullable
description longText nullable
historical_sources longText nullable
color string nullable
sort_order integer default 0
status enum draft,published,archived default draft
timestamps
```

## Tabella `models_3d`

```text
id
site_id foreign cascade
historical_phase_id foreign nullable set null
title string required
slug string nullable
description longText nullable
file_glb string nullable
file_gltf string nullable
file_usdz string nullable
file_fbx_original string nullable
source_file string nullable
thumbnail string nullable
file_size unsignedBigInteger nullable
mime_type string nullable
version string default 1.0.0
polygons_count integer nullable
texture_size string nullable
mobile_optimized boolean default false
draco_compressed boolean default false
scale_x decimal(12,6) default 1
scale_y decimal(12,6) default 1
scale_z decimal(12,6) default 1
default_opacity decimal(4,2) default 1
status enum draft,published,archived default draft
is_active boolean default true
sort_order integer default 0
timestamps
```

## Tabella `ar_anchors`

```text
id
site_id foreign cascade
historical_phase_id foreign nullable set null
model_3d_id foreign nullable set null
name string required
anchor_type enum image_marker,object_marker,geospatial,manual_alignment,plane_anchor,qr_marker,vps required
provider string nullable
external_anchor_id string nullable
latitude decimal(10,7) nullable
longitude decimal(10,7) nullable
altitude decimal(10,2) nullable
heading decimal(10,4) nullable
pitch decimal(10,4) nullable
roll decimal(10,4) nullable
position_x decimal(12,6) default 0
position_y decimal(12,6) default 0
position_z decimal(12,6) default 0
rotation_x decimal(12,6) default 0
rotation_y decimal(12,6) default 0
rotation_z decimal(12,6) default 0
scale_x decimal(12,6) default 1
scale_y decimal(12,6) default 1
scale_z decimal(12,6) default 1
marker_image string nullable
marker_width decimal(10,4) nullable
marker_height decimal(10,4) nullable
reference_object_file string nullable
qr_value string nullable
accuracy decimal(10,4) nullable
confidence decimal(5,2) nullable
calibration_data json nullable
notes text nullable
status enum draft,published,archived default draft
is_active boolean default true
timestamps
```

## Tabella `hotspots`

```text
id
site_id foreign cascade
historical_phase_id foreign nullable set null
model_3d_id foreign nullable set null
title string required
description longText nullable
position_x decimal(12,6) default 0
position_y decimal(12,6) default 0
position_z decimal(12,6) default 0
icon string nullable
media_type string nullable
media_url string nullable
sort_order integer default 0
status enum draft,published,archived default draft
is_active boolean default true
timestamps
```

## Tabella `media`

```text
id
site_id foreign nullable cascade
historical_phase_id foreign nullable set null
model_3d_id foreign nullable set null
hotspot_id foreign nullable set null
type enum image,audio,video,document,archive_photo,historical_map,texture,other required
title string nullable
description text nullable
file_path string required
mime_type string nullable
file_size unsignedBigInteger nullable
sort_order integer default 0
status enum draft,published,archived default draft
timestamps
```

## Tabella `model_versions`

```text
id
model_3d_id foreign cascade
version string required
file_glb string nullable
file_usdz string nullable
file_size unsignedBigInteger nullable
changelog text nullable
is_current boolean default false
created_by unsignedBigInteger nullable
timestamps
```

Aggiungi indici utili su:

```text
status
site_id
historical_phase_id
model_3d_id
slug
latitude
longitude
anchor_type
is_active
```

---

# STEP 2 — Model Eloquent

Genera questi model:

```text
Site
HistoricalPhase
Model3D
ArAnchor
Hotspot
Media
ModelVersion
```

Relazioni richieste:

```php
Site hasMany HistoricalPhase
Site hasMany Model3D
Site hasMany ArAnchor
Site hasMany Hotspot
Site hasMany Media

HistoricalPhase belongsTo Site
HistoricalPhase hasMany Model3D
HistoricalPhase hasMany ArAnchor
HistoricalPhase hasMany Hotspot
HistoricalPhase hasMany Media

Model3D belongsTo Site
Model3D belongsTo HistoricalPhase
Model3D hasMany ArAnchor
Model3D hasMany Hotspot
Model3D hasMany Media
Model3D hasMany ModelVersion

ArAnchor belongsTo Site
ArAnchor belongsTo HistoricalPhase
ArAnchor belongsTo Model3D

Hotspot belongsTo Site
Hotspot belongsTo HistoricalPhase
Hotspot belongsTo Model3D

Media belongsTo Site
Media belongsTo HistoricalPhase
Media belongsTo Model3D
Media belongsTo Hotspot

ModelVersion belongsTo Model3D
```

Nel model `Model3D` imposta:

```php
protected $table = 'models_3d';
```

Aggiungi scope riutilizzabili:

```php
scopePublished($query)
scopeActive($query)
```

Dove utile, aggiungi accessor URL pubblici:

```text
cover_image_url
file_glb_url
file_usdz_url
thumbnail_url
marker_image_url
file_url
```

Gli URL devono usare `Storage::url()`.

---

# STEP 3 — Rotte

Crea rotte admin web protette da auth:

```php
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('sites', SiteController::class);
    Route::resource('historical-phases', HistoricalPhaseController::class);
    Route::resource('models-3d', Model3DController::class);
    Route::resource('ar-anchors', ArAnchorController::class);
    Route::resource('hotspots', HotspotController::class);
    Route::resource('media', MediaController::class);
});
```

Crea API pubbliche:

```php
Route::prefix('api')->group(function () {
    Route::get('/sites', [SiteApiController::class, 'index']);
    Route::get('/sites/nearby', [SiteApiController::class, 'nearby']);
    Route::get('/sites/{id}', [SiteApiController::class, 'show']);
    Route::get('/sites/{id}/ar-content', [ArContentApiController::class, 'show']);
    Route::get('/ar/anchor-by-code/{code}', [ArAnchorApiController::class, 'byCode']);
});
```

Crea API admin protetta per calibrazione:

```php
Route::prefix('api/admin')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/ar-anchors/{id}/calibrate', [ArAnchorApiController::class, 'calibrate']);
});
```

Se Sanctum non è installato, usa il middleware auth disponibile nel progetto.

---

# STEP 4 — Controller admin CRUD

Genera controller:

```text
App\Http\Controllers\Admin\SiteController
App\Http\Controllers\Admin\HistoricalPhaseController
App\Http\Controllers\Admin\Model3DController
App\Http\Controllers\Admin\ArAnchorController
App\Http\Controllers\Admin\HotspotController
App\Http\Controllers\Admin\MediaController
```

Ogni controller deve avere:

```text
index
create
store
show
edit
update
destroy
```

Regole:

* usare validation;
* usare mass assignment protetto con `$fillable` nei model;
* salvare upload in `storage/app/public`;
* salvare nel DB solo path relativi;
* su update, se viene caricato un nuovo file, sostituire il path;
* views Blade minime ma funzionanti.

Cartelle storage suggerite:

```text
sites/{site_id}/cover
sites/{site_id}/markers
sites/{site_id}/models/{model_id}
sites/{site_id}/media
```

---

# STEP 5 — Form Request

Crea Form Request:

```text
StoreSiteRequest
UpdateSiteRequest
StoreHistoricalPhaseRequest
UpdateHistoricalPhaseRequest
StoreModel3DRequest
UpdateModel3DRequest
StoreArAnchorRequest
UpdateArAnchorRequest
StoreHotspotRequest
UpdateHotspotRequest
StoreMediaRequest
UpdateMediaRequest
CalibrateArAnchorRequest
```

Validazioni principali:

```text
name/title required
slug unique quando presente
status in draft,published,archived
anchor_type in image_marker,object_marker,geospatial,manual_alignment,plane_anchor,qr_marker,vps
coordinate numeric nullable
position/rotation/scale numeric nullable
file upload con estensioni consentite
```

Estensioni consentite:

```text
modelli: glb,gltf,usdz,fbx,blend,zip
immagini: jpg,jpeg,png,webp
audio: mp3,wav,m4a
video: mp4,mov,webm
documenti: pdf,doc,docx
```

---

# STEP 6 — API Resource JSON

Genera Resource:

```text
SiteResource
SiteDetailResource
HistoricalPhaseResource
Model3DResource
ArAnchorResource
HotspotResource
ArContentResource
```

## `GET /api/sites`

Restituisce siti pubblicati.

Payload:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Chiesa di San Francesco",
      "slug": "chiesa-san-francesco",
      "short_description": "...",
      "cover_image_url": "...",
      "city": "Nocera Inferiore",
      "province": "Salerno",
      "latitude": 40.745,
      "longitude": 14.642
    }
  ]
}
```

## `GET /api/sites/nearby?lat=&lng=&radius=`

Calcola distanza con Haversine.

Restituisce solo siti pubblicati entro il raggio in metri.

## `GET /api/sites/{id}`

Restituisce sito pubblicato con fasi pubblicate.

## `GET /api/sites/{id}/ar-content`

API principale per Unity.

Deve restituire:

```text
site
phases published ordinate
models published active
anchors published active
hotspots published active
```

Payload struttura:

```json
{
  "site": {
    "id": 1,
    "name": "Chiesa di San Francesco",
    "slug": "chiesa-san-francesco",
    "latitude": 40.745,
    "longitude": 14.642
  },
  "phases": [
    {
      "id": 1,
      "title": "Fase medievale",
      "period_label": "XIII secolo",
      "year_from": 1200,
      "year_to": 1300,
      "description": "...",
      "models": [
        {
          "id": 10,
          "title": "Ricostruzione facciata medievale",
          "file_glb_url": "...",
          "file_usdz_url": null,
          "thumbnail_url": "...",
          "version": "1.0.0",
          "default_opacity": 0.75,
          "scale": {"x": 1, "y": 1, "z": 1},
          "anchors": [
            {
              "id": 5,
              "name": "Portale principale",
              "anchor_type": "image_marker",
              "marker_image_url": "...",
              "marker_width": 1.8,
              "marker_height": 2.4,
              "latitude": null,
              "longitude": null,
              "altitude": null,
              "heading": null,
              "pitch": null,
              "roll": null,
              "position": {"x": 0, "y": 0, "z": 0},
              "rotation": {"x": 0, "y": 180, "z": 0},
              "scale": {"x": 1, "y": 1, "z": 1}
            }
          ],
          "hotspots": [
            {
              "id": 3,
              "title": "Portale gotico",
              "description": "...",
              "position": {"x": 0.2, "y": 1.4, "z": 0},
              "media_type": "image",
              "media_url": "..."
            }
          ]
        }
      ]
    }
  ]
}
```

## `GET /api/ar/anchor-by-code/{code}`

Cerca `qr_value = code` su `ar_anchors` published active.

Risposta:

```json
{
  "site_id": 1,
  "anchor_id": 5,
  "redirect_api": "/api/sites/1/ar-content"
}
```

## `POST /api/admin/ar-anchors/{id}/calibrate`

Aggiorna:

```text
position_x/y/z
rotation_x/y/z
scale_x/y/z
accuracy
confidence
calibration_data
```

Risposta: resource dell’ancoraggio aggiornato.

---

# STEP 7 — Blade admin minimo

Genera viste minime funzionanti:

```text
resources/views/admin/layout.blade.php
resources/views/admin/sites/index.blade.php
resources/views/admin/sites/create.blade.php
resources/views/admin/sites/edit.blade.php
resources/views/admin/historical_phases/index.blade.php
resources/views/admin/historical_phases/create.blade.php
resources/views/admin/historical_phases/edit.blade.php
resources/views/admin/models_3d/index.blade.php
resources/views/admin/models_3d/create.blade.php
resources/views/admin/models_3d/edit.blade.php
resources/views/admin/ar_anchors/index.blade.php
resources/views/admin/ar_anchors/create.blade.php
resources/views/admin/ar_anchors/edit.blade.php
resources/views/admin/hotspots/index.blade.php
resources/views/admin/hotspots/create.blade.php
resources/views/admin/hotspots/edit.blade.php
resources/views/admin/media/index.blade.php
resources/views/admin/media/create.blade.php
resources/views/admin/media/edit.blade.php
```

Layout minimale:

* menu admin;
* messaggi success/error;
* form con Bootstrap semplice o HTML base;
* tabella index con azioni edit/delete.

Non perdere tempo in UI avanzata.

---

# STEP 8 — Seeder demo

Crea seeder:

```text
ArDemoSeeder
```

Dati:

```text
Site: Chiesa di San Francesco
City: Nocera Inferiore
Province: Salerno
Status: published

Historical phases:
1. Fase medievale, XIII secolo, published
2. Fase moderna, XVIII secolo, published
3. Stato attuale, XXI secolo, published

Models:
1 modello placeholder per ogni fase

Anchor:
1 image_marker per il modello medievale

Hotspots:
3 hotspot collegati al modello medievale
```

Usare path file placeholder, senza generare file reali.

---

# STEP 9 — File helper

Crea helper o trait per:

```text
uploadFile($requestFile, $directory)
publicUrl($path)
deleteFileIfExists($path)
```

Deve usare `Storage::disk('public')`.

---

# STEP 10 — Criteri di accettazione

Il lavoro è finito quando:

```text
1. Le migration girano senza errori.
2. I model hanno relazioni corrette.
3. Il pannello admin permette CRUD base.
4. Upload GLB e marker image funziona.
5. I file sono salvati nello storage pubblico.
6. /api/sites restituisce solo siti published.
7. /api/sites/{id}/ar-content restituisce JSON completo per Unity.
8. Draft e archived non compaiono nelle API pubbliche.
9. La calibrazione aggiorna un ancoraggio esistente.
10. Il seeder demo crea dati testabili.
```

---

