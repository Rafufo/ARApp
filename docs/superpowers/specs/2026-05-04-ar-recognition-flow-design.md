---
title: AR Recognition Flow — Dual Mode
date: 2026-05-04
status: approved
---

## Obiettivo

L'utente apre la camera, inquadra un bene culturale, lo fa riconoscere automaticamente tramite AI visiva (DetectImage). Se il sito ha contenuti AR 3D, gli vengono proposte le ipotesi ricostruttive e può sovrapporre il modello 3D al bene reale. Se non ha contenuti AR, vengono mostrate le informazioni descrittive del sito.

---

## Flusso utente

```
RecognitionScene
  └─ Camera live feed full screen
  └─ Pulsante "Scansiona" (o auto ogni 2s)
  └─ Frame JPEG → POST DetectImage /api/query/
  └─ similarity > threshold?
        ├─ NO  → overlay "Bene non riconosciuto, riprova"
        │        (sotto threshold ma vicino → "Forse: [nome]?" + conferma manuale)
        └─ SÌ  → GET Laravel /api/sites/by-slug/{slug}
                    ├─ has_ar_content = true
                    │     → GET /api/sites/{id}/ar-content
                    │     → ReconstructionPanel (descrizione + lista fasi)
                    │     → utente tap fase
                    │     → SetCurrentSite + SetCurrentPhase
                    │     → LoadScene("ARScene")
                    └─ has_ar_content = false
                          → SiteInfoPanel (nome, descrizione, cover, periodo)

ARScene
  └─ Carica solo la fase in SiteRepository.CurrentPhase
  └─ Image tracking → sovrappone GLB al bene
  └─ Tasto "Cambia ricostruzione" → torna a ReconstructionPanel (no re-scan)
```

---

## Architettura

### Scene Unity

| Scene | Ruolo |
|-------|-------|
| `RecognitionScene` | Camera + riconoscimento + selezione fase |
| `ARScene` | AR overlay (esistente, modificato) |

### Nuovi script C#

| Script | Namespace | Responsabilità |
|--------|-----------|----------------|
| `RecognitionController` | `App.AR` | Cattura frame JPEG, chiama DetectImage, gestisce risultato e transizione |
| `SiteInfoPanel` | `App.UI` | UI info-only: nome, descrizione, immagine cover, periodo |
| `ReconstructionPanel` | `App.UI` | Lista fasi ricostruttive, tap → avvia AR |
| `PhaseCardView` | `App.UI` | Singola card fase, tap → `OnPhaseSelected(phaseId)` |

### Script modificati

| Script | Modifica |
|--------|---------|
| `ApiClient` | + `RecognizeAsync(byte[] jpeg)` → DetectImage; + `GetSiteBySlugAsync(string slug)` → Laravel |
| `AppConfig` | + `DetectImageBaseUrl`; + `RecognitionThreshold` (default 0.75); + `RecognitionAutoIntervalSeconds` (default 0 = manuale) |
| `SiteRepository` | + `CurrentPhaseId` property; + `SetCurrentPhase(int id)` |
| `ARSceneBootstrap` | Filtra su `SiteRepository.CurrentPhaseId` — carica solo quella fase invece di tutte |

---

## Backend Laravel

### Migration

```sql
ALTER TABLE sites ADD COLUMN has_ar_content TINYINT(1) NOT NULL DEFAULT 0;
```

### API

**Nuovo endpoint:**
```
GET /api/sites/by-slug/{slug}
→ { id, name, slug, description, cover_image_url, has_ar_content, city, ... }
```

**Endpoint esistente (nessuna modifica):**
```
GET /api/sites/{id}/ar-content
→ { site, phases: [{ id, title, description, models: [{ file_glb_url, ... }] }] }
```

### Admin backoffice

- Campo toggle `has_ar_content` nel form di creazione/modifica sito
- Visibile nella lista siti come colonna "AR 3D"

---

## Flusso dati dettagliato

```
1. RecognitionController.CaptureFrame()
   → JPEG bytes (ridimensionati a max 640px lato lungo per performance)

2. ApiClient.RecognizeAsync(bytes)
   POST {DetectImageBaseUrl}/api/query/?top_k=1&threshold={RecognitionThreshold}
   → { matches: [{ image: { title: "chiesa-san-francesco", similarity: 0.91 } }] }

3. ApiClient.GetSiteBySlugAsync("chiesa-san-francesco")
   GET {LaravelBaseUrl}/api/sites/by-slug/chiesa-san-francesco
   → { id: 1, name: "...", has_ar_content: true, ... }

4a. has_ar_content = true:
    SiteRepository.LoadArContentAsync(1)   ← già esistente
    → ReconstructionPanel.Show(site, phases)

4b. has_ar_content = false:
    → SiteInfoPanel.Show(site)

5. Utente tap fase (solo modalità AR):
    SiteRepository.SetCurrentSite(1)
    SiteRepository.SetCurrentPhase(phaseId)
    SceneManager.LoadScene("ARScene")

6. ARSceneBootstrap:
    content = await LoadArContentAsync(siteId)
    phase   = content.phases.First(p => p.id == SiteRepository.CurrentPhaseId)
    await contentManager.InitializeAsync(phase)
```

---

## Mapping DetectImage → Laravel

Il campo `title` di ogni immagine in DetectImage deve corrispondere allo `slug` del sito in Laravel.

Esempio: immagine DetectImage con `title = "chiesa-san-francesco"` → sito Laravel con `slug = "chiesa-san-francesco"`.

L'admin configura i titoli in DetectImage coerentemente con gli slug Laravel.

---

## Stati app

```
Idle
  → Scanning       (frame catturato, in attesa risposta DetectImage)
    → Recognizing  (DetectImage risposto, in attesa risposta Laravel)
      → SiteFound
          → [AR]   WaitingForMarker → MarkerFound → ContentVisible
          → [Info] InfoVisible
      → NotRecognized → Idle
      → Error → Idle
```

---

## Error handling

| Caso | Comportamento |
|------|--------------|
| DetectImage non raggiungibile | Toast "Servizio riconoscimento non disponibile", → Idle |
| similarity < threshold | Overlay "Bene non riconosciuto, riprova" |
| similarity in zona grigia (threshold-0.1 < s < threshold) | "Forse: [nome sito]?" + tasto conferma |
| Slug non trovato in Laravel | Toast "Sito non in catalogo", → Idle |
| `has_ar_content=true` ma nessun GLB | Fallback a SiteInfoPanel + warning log |
| Laravel non raggiungibile | Schermata errore con tasto Riprova |
| MarkerLost | Overlay semitrasparente "Inquadra il bene" senza nascondere modello |
| Camera non disponibile | Schermata errore permessi |
| Scan doppio (utente re-tappa) | Ignorato (`_isScanning` flag) |
| Offline | Usa cache `FileCacheService` per ar-content già scaricati |

---

## Parametri configurabili (AppConfig)

| Campo | Default | Descrizione |
|-------|---------|-------------|
| `DetectImageBaseUrl` | `http://127.0.0.1:8000` | URL backend DetectImage |
| `RecognitionThreshold` | `0.75` | Soglia similarity per match positivo |
| `RecognitionGrayZoneOffset` | `0.10` | Offset per zona grigia "Forse" |
| `RecognitionAutoIntervalSeconds` | `0` | 0 = manuale, >0 = auto scan |
| `RecognitionMaxImageSizePx` | `640` | Lato lungo max JPEG inviato |
