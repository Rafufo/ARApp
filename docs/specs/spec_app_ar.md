# CLAUDE CODE SPEC — App Mobile AR Beni Culturali

## Modalità di lavoro richiesta

Lavora per step incrementali. Non generare spiegazioni lunghe. Produci codice funzionante, file completi e modifiche coerenti.

Obiettivo: creare una app mobile AR che permetta all’utente di inquadrare un bene culturale e visualizzare uno o più modelli 3D sovrapposti, relativi alle diverse fasi storiche del bene.

La app deve consumare le API del backend AR beni culturali.

Stack consigliato:

```text
Unity
AR Foundation
ARCore Android
ARKit iOS
C#
GLB/GLTF runtime loader
REST API JSON
```

Formato modelli 3D principale:

```text
.glb
```

Obiettivo MVP:

```text
1 sito culturale
3 fasi storiche
3 modelli GLB
1 image marker
1 o più ancoraggi AR
hotspot informativi
timeline storica
slider trasparenza
modalità calibrazione admin
```

---

# STEP 1 — Struttura progetto Unity

Crea questa struttura cartelle:

```text
Assets/
  App/
    Scenes/
    Scripts/
      Api/
      AR/
      Config/
      Data/
      Models/
      UI/
      Utils/
    Prefabs/
      AR/
      UI/
      Hotspots/
    Materials/
    Resources/
    StreamingAssets/
```

Scene richieste:

```text
SplashScene
HomeScene
SiteListScene
ARScene
CalibrationScene
```

Per MVP, se necessario, si può usare una sola scena `ARScene` con UI integrata.

---

# STEP 2 — Configurazione AR Foundation

Installa e configura:

```text
AR Foundation
ARCore XR Plugin
ARKit XR Plugin
XR Plugin Management
```

In `ARScene` aggiungi:

```text
AR Session
XR Origin / AR Session Origin
AR Camera
AR Tracked Image Manager
AR Plane Manager optional
AR Raycast Manager optional
AR Anchor Manager optional
AR Occlusion Manager optional
```

Prefab principali:

```text
ARContentRoot.prefab
ModelContainer.prefab
Hotspot.prefab
TimelineButton.prefab
LoadingPanel.prefab
ErrorPanel.prefab
```

---

# STEP 3 — Config app

Crea file:

```text
Assets/App/Scripts/Config/AppConfig.cs
```

Contenuto richiesto:

```csharp
public static class AppConfig
{
    public const string ApiBaseUrl = "https://example.com/api";
    public const float DefaultModelOpacity = 1.0f;
    public const int RequestTimeoutSeconds = 30;
}
```

Rendere facile modificare `ApiBaseUrl`.

---

# STEP 4 — DTO dati API

Crea DTO C# compatibili con JSON backend.

Cartella:

```text
Assets/App/Scripts/Data/
```

Classi:

```text
SiteDto
SiteListResponseDto
ArContentResponseDto
HistoricalPhaseDto
Model3DDto
ArAnchorDto
HotspotDto
Vector3Dto
```

Struttura minima:

```csharp
[Serializable]
public class ArContentResponseDto
{
    public SiteDto site;
    public List<HistoricalPhaseDto> phases;
}
```

```csharp
[Serializable]
public class SiteDto
{
    public int id;
    public string name;
    public string slug;
    public string short_description;
    public string cover_image_url;
    public string city;
    public string province;
    public double latitude;
    public double longitude;
}
```

```csharp
[Serializable]
public class HistoricalPhaseDto
{
    public int id;
    public string title;
    public string period_label;
    public int? year_from;
    public int? year_to;
    public string description;
    public List<Model3DDto> models;
}
```

```csharp
[Serializable]
public class Model3DDto
{
    public int id;
    public string title;
    public string file_glb_url;
    public string file_usdz_url;
    public string thumbnail_url;
    public string version;
    public float default_opacity;
    public Vector3Dto scale;
    public List<ArAnchorDto> anchors;
    public List<HotspotDto> hotspots;
}
```

```csharp
[Serializable]
public class ArAnchorDto
{
    public int id;
    public string name;
    public string anchor_type;
    public string provider;
    public string external_anchor_id;
    public string marker_image_url;
    public float? marker_width;
    public float? marker_height;
    public double? latitude;
    public double? longitude;
    public double? altitude;
    public float? heading;
    public float? pitch;
    public float? roll;
    public Vector3Dto position;
    public Vector3Dto rotation;
    public Vector3Dto scale;
}
```

```csharp
[Serializable]
public class HotspotDto
{
    public int id;
    public string title;
    public string description;
    public Vector3Dto position;
    public string media_type;
    public string media_url;
}
```

```csharp
[Serializable]
public class Vector3Dto
{
    public float x;
    public float y;
    public float z;
}
```

Se `JsonUtility` non gestisce bene liste/root complessi, usa Newtonsoft JSON.

---

# STEP 5 — API Client

Crea:

```text
Assets/App/Scripts/Api/ApiClient.cs
```

Metodi richiesti:

```csharp
Task<List<SiteDto>> GetSitesAsync()
Task<List<SiteDto>> GetNearbySitesAsync(double lat, double lng, float radiusMeters)
Task<SiteDto> GetSiteAsync(int siteId)
Task<ArContentResponseDto> GetArContentAsync(int siteId)
Task<AnchorByCodeResponseDto> GetAnchorByCodeAsync(string code)
Task<bool> CalibrateAnchorAsync(int anchorId, CalibrationPayload payload, string token)
```

Regole:

* usare UnityWebRequest;
* gestire timeout;
* gestire errori HTTP;
* loggare errori in modo leggibile;
* restituire eccezioni controllate o result object;
* supportare Bearer token per API admin calibrazione.

---

# STEP 6 — Site Repository

Crea:

```text
Assets/App/Scripts/Models/SiteRepository.cs
```

Responsabilità:

```text
- caricare lista siti da API;
- caricare contenuto AR di un sito;
- tenere cache in memoria;
- fornire sito selezionato alla ARScene.
```

Metodi:

```csharp
Task<List<SiteDto>> LoadSitesAsync()
Task<ArContentResponseDto> LoadArContentAsync(int siteId)
void SetCurrentSite(int siteId)
int GetCurrentSiteId()
ArContentResponseDto GetCurrentArContent()
```

---

# STEP 7 — Download e cache modelli 3D

Crea:

```text
Assets/App/Scripts/Utils/FileCacheService.cs
```

Responsabilità:

```text
- scaricare file GLB da URL;
- salvarli in Application.persistentDataPath;
- evitare download ripetuti se il file esiste già;
- supportare invalidazione tramite version;
- restituire path locale del modello.
```

Metodi:

```csharp
Task<string> GetOrDownloadFileAsync(string url, string cacheKey, string version)
bool Exists(string cacheKey, string version)
void ClearCache()
```

Cartella cache:

```text
Application.persistentDataPath/ar_models/
```

---

# STEP 8 — Runtime GLB Loader

Integra un loader GLB/GLTF runtime.

Opzioni:

```text
glTFast consigliato
UniGLTF alternativa
```

Crea wrapper:

```text
Assets/App/Scripts/AR/RuntimeModelLoader.cs
```

Metodi:

```csharp
Task<GameObject> LoadModelAsync(string localFilePath, Transform parent)
void UnloadModel(GameObject model)
```

Regole:

* il modello viene istanziato dentro `ModelContainer`;
* applicare scala, rotazione, posizione da backend;
* applicare opacità default;
* gestire errori di caricamento.

---

# STEP 9 — AR Content Manager

Crea:

```text
Assets/App/Scripts/AR/ARContentManager.cs
```

Responsabilità:

```text
- ricevere ArContentResponseDto;
- gestire fasi storiche;
- caricare modello della fase selezionata;
- posizionare modello usando ancoraggio;
- mostrare/nascondere hotspot;
- aggiornare trasparenza;
- cambiare fase storica da UI timeline.
```

Campi:

```csharp
public Transform arContentRoot;
public Transform modelContainer;
public GameObject hotspotPrefab;
```

Metodi:

```csharp
Task InitializeAsync(ArContentResponseDto content)
Task ShowPhaseAsync(int phaseId)
Task ShowModelAsync(Model3DDto model, ArAnchorDto anchor)
void ApplyAnchor(GameObject model, ArAnchorDto anchor)
void SetOpacity(float opacity)
void ClearCurrentModel()
void CreateHotspots(Model3DDto model)
```

Applicazione transform:

```text
position = anchor.position
rotation = Quaternion.Euler(anchor.rotation.x, anchor.rotation.y, anchor.rotation.z)
scale = anchor.scale * model.scale
```

---

# STEP 10 — Image Tracking

Crea:

```text
Assets/App/Scripts/AR/ImageTrackingController.cs
```

Responsabilità:

```text
- ascoltare ARTrackedImageManager.trackedImagesChanged;
- riconoscere marker image;
- quando marker è tracciato, agganciare ARContentRoot alla posa del marker;
- quando marker è perso, mantenere contenuto o mostrare warning.
```

Metodi:

```csharp
void ConfigureMarkers(List<ArAnchorDto> anchors)
void OnTrackedImagesChanged(ARTrackedImagesChangedEventArgs args)
void OnMarkerFound(ARTrackedImage trackedImage)
void OnMarkerUpdated(ARTrackedImage trackedImage)
void OnMarkerLost(ARTrackedImage trackedImage)
```

Nota:

AR Foundation richiede una Reference Image Library. Per MVP si può:

```text
- usare marker preconfigurati in editor;
- associare il nome immagine al marker/anchor del backend;
- non generare runtime library se troppo complesso.
```

Per step avanzato, implementare runtime image library se supportato dal device.

---

# STEP 11 — Geospatial / GPS fallback

Per MVP implementare solo struttura dati e fallback GPS semplice.

Crea:

```text
Assets/App/Scripts/AR/GeoAnchorController.cs
```

Responsabilità:

```text
- leggere coordinate sito/ancoraggio;
- verificare distanza utente-sito;
- abilitare contenuti solo se vicino al sito;
- preparare estensione futura ARCore Geospatial/VPS.
```

Metodi:

```csharp
Task<bool> IsUserNearSiteAsync(SiteDto site, float maxDistanceMeters)
float CalculateDistanceMeters(double lat1, double lng1, double lat2, double lng2)
```

Non implementare VPS completo nel MVP.

---

# STEP 12 — UI AR

Crea UI minima in `ARScene`:

```text
TopBar
- nome sito
- pulsante indietro

TimelinePanel
- bottoni fasi storiche

OpacitySlider
- slider 0..1

InfoPanel
- titolo fase
- descrizione fase

LoadingPanel
ErrorPanel
```

Crea:

```text
Assets/App/Scripts/UI/ARSceneUIController.cs
```

Metodi:

```csharp
void SetSiteTitle(string title)
void BuildTimeline(List<HistoricalPhaseDto> phases)
void SetLoading(bool value)
void ShowError(string message)
void ShowPhaseInfo(HistoricalPhaseDto phase)
void BindOpacitySlider(Action<float> onChanged)
```

Quando utente clicca una fase:

```text
ARContentManager.ShowPhaseAsync(phaseId)
```

Quando muove slider:

```text
ARContentManager.SetOpacity(value)
```

---

# STEP 13 — Hotspot

Crea prefab `Hotspot.prefab`.

Crea script:

```text
Assets/App/Scripts/UI/HotspotView.cs
```

Responsabilità:

```text
- mostrare icona/pulsante in 3D;
- mantenere orientamento verso camera;
- al click mostrare pannello info;
- supportare titolo, descrizione, media_url.
```

Metodi:

```csharp
void Initialize(HotspotDto dto)
void LookAtCamera()
void OnClick()
```

Crea manager opzionale:

```text
HotspotManager.cs
```

---

# STEP 14 — Opacità modelli

Crea utility:

```text
Assets/App/Scripts/Utils/MaterialOpacityUtility.cs
```

Metodo:

```csharp
public static void SetOpacity(GameObject root, float opacity)
```

Regole:

* attraversare tutti i Renderer figli;
* rendere i materiali trasparenti;
* impostare alpha;
* gestire Standard/URP material dove possibile;
* evitare crash se materiale nullo.

---

# STEP 15 — Calibration Mode Admin

Crea scena o pannello:

```text
CalibrationScene
```

Oppure modalità speciale dentro `ARScene`.

Crea:

```text
Assets/App/Scripts/AR/CalibrationController.cs
```

Responsabilità:

```text
- caricare sito/modello/ancoraggio;
- permettere spostamento modello su X/Y/Z;
- permettere rotazione X/Y/Z;
- permettere scala uniforme;
- salvare dati al backend tramite API calibrate;
```

UI calibrazione:

```text
Move X + / -
Move Y + / -
Move Z + / -
Rotate Y + / -
Scale + / -
Reset
Save Calibration
```

Payload:

```csharp
public class CalibrationPayload
{
    public float position_x;
    public float position_y;
    public float position_z;
    public float rotation_x;
    public float rotation_y;
    public float rotation_z;
    public float scale_x;
    public float scale_y;
    public float scale_z;
    public float? accuracy;
    public float? confidence;
    public object calibration_data;
}
```

Endpoint:

```text
POST /api/admin/ar-anchors/{id}/calibrate
```

Usare Bearer token.

---

# STEP 16 — Home e lista siti

Crea UI semplice:

```text
HomeScene
- pulsante Avvia AR
- pulsante Lista siti

SiteListScene
- elenco siti da API
- click sito → salva currentSiteId → ARScene
```

Script:

```text
HomeController.cs
SiteListController.cs
SiteCardView.cs
```

Per MVP, è accettabile hardcodare un `siteId` di test se la lista non è pronta.

---

# STEP 17 — ARScene flow

All’avvio di `ARScene`:

```text
1. Mostra LoadingPanel.
2. Recupera currentSiteId.
3. Chiama GET /api/sites/{id}/ar-content.
4. Configura marker/anchors.
5. Costruisce timeline.
6. Carica prima fase disponibile.
7. Attende image marker oppure posiziona contenuto in fallback manuale.
8. Nasconde LoadingPanel.
```

Se errore:

```text
Mostra ErrorPanel con messaggio leggibile.
```

---

# STEP 18 — Gestione stati AR

Crea enum:

```csharp
public enum ARAppState
{
    Loading,
    WaitingForMarker,
    MarkerFound,
    ContentVisible,
    MarkerLost,
    Error
}
```

Crea:

```text
Assets/App/Scripts/AR/ARStateManager.cs
```

Metodi:

```csharp
void SetState(ARAppState state)
ARAppState GetState()
```

Usare lo stato per aggiornare UI.

---

# STEP 19 — Error handling

Gestire questi errori:

```text
API non raggiungibile
siteId non valido
contenuto AR vuoto
modello GLB mancante
download modello fallito
loader GLB fallito
marker non trovato
permesso camera negato
permesso location negato
calibrazione non autorizzata
```

Mostrare messaggi semplici in UI.

---

# STEP 20 — Permessi mobile

Android:

```text
Camera
Internet
Access Fine Location optional
Access Coarse Location optional
```

iOS:

```text
NSCameraUsageDescription
NSLocationWhenInUseUsageDescription optional
```

---

# STEP 21 — Build target

Configurare:

```text
Android min API compatibile ARCore
iOS compatibile ARKit
Portrait o Landscape secondo scelta progetto
Internet access enabled
Camera permission enabled
```

---

# STEP 22 — Criteri di accettazione MVP app

Il lavoro è finito quando:

```text
1. Unity apre ARScene senza errori.
2. La app chiama GET /api/sites/{id}/ar-content.
3. Il JSON viene deserializzato nei DTO.
4. La timeline mostra le fasi storiche.
5. Il modello GLB della fase selezionata viene scaricato o letto da cache.
6. Il modello viene caricato in scena.
7. Posizione, rotazione e scala vengono applicate dall’ancoraggio.
8. Lo slider cambia opacità del modello.
9. Cambiando fase cambia modello.
10. Gli hotspot vengono creati e sono cliccabili.
11. Image tracking aggancia il contenuto al marker preconfigurato.
12. Se il marker non è disponibile, esiste fallback manuale o messaggio chiaro.
13. Calibration mode consente modifica transform e invio al backend.
14. Errori API/download/loading sono mostrati in UI.
```

---

# STEP 23 — File minimi da generare

Genera almeno questi file:

```text
Assets/App/Scripts/Config/AppConfig.cs
Assets/App/Scripts/Data/SiteDto.cs
Assets/App/Scripts/Data/SiteListResponseDto.cs
Assets/App/Scripts/Data/ArContentResponseDto.cs
Assets/App/Scripts/Data/HistoricalPhaseDto.cs
Assets/App/Scripts/Data/Model3DDto.cs
Assets/App/Scripts/Data/ArAnchorDto.cs
Assets/App/Scripts/Data/HotspotDto.cs
Assets/App/Scripts/Data/Vector3Dto.cs
Assets/App/Scripts/Data/AnchorByCodeResponseDto.cs
Assets/App/Scripts/Data/CalibrationPayload.cs
Assets/App/Scripts/Api/ApiClient.cs
Assets/App/Scripts/Models/SiteRepository.cs
Assets/App/Scripts/Utils/FileCacheService.cs
Assets/App/Scripts/Utils/MaterialOpacityUtility.cs
Assets/App/Scripts/AR/RuntimeModelLoader.cs
Assets/App/Scripts/AR/ARContentManager.cs
Assets/App/Scripts/AR/ImageTrackingController.cs
Assets/App/Scripts/AR/GeoAnchorController.cs
Assets/App/Scripts/AR/CalibrationController.cs
Assets/App/Scripts/AR/ARStateManager.cs
Assets/App/Scripts/UI/ARSceneUIController.cs
Assets/App/Scripts/UI/HotspotView.cs
Assets/App/Scripts/UI/HomeController.cs
Assets/App/Scripts/UI/SiteListController.cs
Assets/App/Scripts/UI/SiteCardView.cs
```

---


