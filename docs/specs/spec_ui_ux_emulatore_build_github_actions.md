# SPEC — UI/UX Dashboard Admin, UI/UX App Unity AR, Emulatore App Mobile e Build-as-a-Service GitHub Actions

## Obiettivo generale

Implementare un miglioramento completo del progetto, intervenendo su quattro aree principali:

1. **UI/UX della dashboard admin Laravel**
2. **UI/UX dell’app mobile AR Unity**
3. **Emulatore / Mobile Preview dell’app dentro la dashboard admin**
4. **Build-as-a-Service tramite GitHub Actions per compilare l’app Unity**

Il progetto è composto da:

```text
backend/
unity-app/
.github/workflows/
```

Se la struttura reale è diversa, adattarsi alla struttura esistente.

---

## Regole generali di lavoro

Claude Code deve:

- analizzare prima la struttura esistente del progetto;
- non riscrivere tutto inutilmente;
- non rompere codice già funzionante;
- non modificare il database se non strettamente necessario;
- non introdurre dipendenze inutili;
- mantenere nomi coerenti con model, controller, route e relazioni già presenti;
- adattarsi se i nomi dei file o delle relazioni sono diversi da quelli indicati;
- generare codice completo e funzionante;
- lavorare in modo incrementale;
- non scrivere spiegazioni lunghe;
- alla fine riepilogare:
  - file creati;
  - file modificati;
  - nuove rotte aggiunte;
  - istruzioni minime di test;
  - eventuali secrets GitHub necessari;
  - eventuali limiti o TODO.

---

# Parte 1 — UI/UX Dashboard Admin Laravel

## Obiettivo

Migliorare la dashboard admin Laravel rendendola un CMS professionale per la gestione di contenuti AR e beni culturali.

La dashboard deve gestire:

- siti culturali;
- fasi storiche;
- modelli 3D;
- ancoraggi AR;
- hotspot;
- media;
- calibrazioni;
- preview app mobile.

## Stile richiesto

La UI deve essere:

- moderna;
- elegante;
- istituzionale;
- culturale;
- responsive;
- pulita;
- leggibile;
- adatta a un gestionale museale / culturale.

Palette consigliata:

```text
primary: blu scuro / indaco
secondary: sabbia / oro tenue
background: grigio chiarissimo
card: bianco
testo: grigio scuro
success: verde
warning: ambra
danger: rosso
```

---

## Layout principale admin

Migliorare o creare:

```text
resources/views/admin/layout.blade.php
```

Il layout deve includere:

- sidebar laterale;
- topbar;
- breadcrumb;
- area contenuto;
- messaggi flash success/error;
- pulsanti azione coerenti;
- responsive mobile/tablet.

## Sidebar admin

La sidebar deve contenere:

```text
Dashboard
Siti culturali
Fasi storiche
Modelli 3D
Ancoraggi AR
Hotspot
Media
Emulatore App
Calibrazioni
Impostazioni
```

Ogni voce deve avere:

- icona;
- label;
- stato active.

---

## Dashboard home

Creare o migliorare:

```text
resources/views/admin/dashboard.blade.php
```

La dashboard deve mostrare card statistiche:

- Totale siti;
- Siti pubblicati;
- Fasi storiche;
- Modelli 3D;
- Ancoraggi AR;
- Hotspot;
- Media caricati;
- Contenuti in bozza.

Aggiungere sezioni:

- Ultimi siti modificati;
- Ultimi modelli caricati;
- Ancoraggi da verificare;
- Contenuti in bozza.

Usare:

- card;
- badge;
- tabelle compatte;
- empty state.

---

## Pagine index admin

Migliorare le pagine index:

```text
resources/views/admin/sites/index.blade.php
resources/views/admin/historical_phases/index.blade.php
resources/views/admin/models_3d/index.blade.php
resources/views/admin/ar_anchors/index.blade.php
resources/views/admin/hotspots/index.blade.php
resources/views/admin/media/index.blade.php
```

Ogni index deve avere:

- titolo pagina;
- descrizione breve;
- pulsante “Nuovo”;
- filtri base;
- tabella responsive;
- badge stato: `draft`, `published`, `archived`;
- badge active/inactive dove presente;
- azioni: visualizza, modifica, elimina;
- empty state se non ci sono record.

### Index siti

Per `sites/index` mostrare:

- cover image;
- nome sito;
- città;
- coordinate;
- stato;
- numero fasi;
- numero modelli;
- numero ancoraggi;
- pulsante “Anteprima App”;
- azioni.

### Index modelli 3D

Per `models_3d/index` mostrare:

- thumbnail;
- titolo;
- sito;
- fase storica;
- versione;
- ottimizzato mobile;
- dimensione file;
- stato;
- azioni.

### Index ancoraggi AR

Per `ar_anchors/index` mostrare:

- nome;
- sito;
- modello;
- tipo ancoraggio;
- provider;
- marker/geospatial;
- stato;
- active;
- azioni.

---

# Parte 2 — Form Admin

Migliorare tutte le form admin:

```text
sites/create/edit
historical_phases/create/edit
models_3d/create/edit
ar_anchors/create/edit
hotspots/create/edit
media/create/edit
```

Ogni form deve avere:

- sezioni raggruppate in card;
- label chiare;
- help text sotto i campi tecnici;
- validazione errori visibile;
- pulsanti Salva / Annulla;
- layout a due colonne dove utile;
- anteprima file già caricato.

---

## Form ancoraggio AR

Per la form degli ancoraggi AR creare sezioni chiare:

1. Dati generali
2. Tipo ancoraggio
3. Coordinate geografiche
4. Transform modello
5. Marker / QR / Object Reference
6. Dati tecnici
7. Stato pubblicazione

Per transform modello mostrare input:

```text
Position X
Position Y
Position Z

Rotation X
Rotation Y
Rotation Z

Scale X
Scale Y
Scale Z
```

Aggiungere help text:

```text
Questi valori determinano come il modello 3D viene sovrapposto al bene reale.
```

---

## Upload file

Migliorare la UX degli upload file:

- area upload chiara;
- mostrare file attuale se presente;
- preview immagine/thumbnail quando possibile;
- nome file visibile;
- dimensione file visibile se disponibile;
- formati ammessi ben indicati.

Per modelli 3D mostrare:

```text
Formati consigliati: GLB, GLTF, USDZ
```

---

## Componenti Blade riusabili

Creare o migliorare partial/componenti Blade:

```text
resources/views/admin/partials/status-badge.blade.php
resources/views/admin/partials/active-badge.blade.php
resources/views/admin/partials/stat-card.blade.php
resources/views/admin/partials/form-section.blade.php
resources/views/admin/partials/table-actions.blade.php
resources/views/admin/partials/file-preview.blade.php
resources/views/admin/partials/empty-state.blade.php
resources/views/admin/partials/breadcrumb.blade.php
```

Usare questi componenti nelle pagine admin.

---

## CSS dashboard

Se il progetto usa Bootstrap, migliorare usando Bootstrap.

Se non esiste CSS dedicato, creare:

```text
public/css/admin.css
```

oppure, se il progetto usa Vite:

```text
resources/css/admin.css
```

Il CSS deve includere:

- layout sidebar;
- topbar;
- cards;
- buttons;
- badges;
- forms;
- tables;
- responsive mobile;
- empty states;
- mobile preview styles.

---

# Parte 3 — Emulatore App Mobile nella Dashboard Admin

## Obiettivo

Aggiungere nel backend Laravel una sezione **“Emulatore App Mobile”** o **“Mobile Preview”**.

Questa sezione deve simulare dalla dashboard admin il comportamento dell’app mobile AR, senza aprire Unity.

La preview deve permettere di controllare:

- scheda sito;
- timeline fasi storiche;
- modello 3D GLB;
- slider opacità;
- hotspot;
- ancoraggi;
- endpoint API JSON;
- eventuali problemi di configurazione.

---

## Rotta

Aggiungere rotta admin protetta da auth:

```text
GET /admin/sites/{site}/mobile-preview
```

Nome rotta:

```text
admin.sites.mobile-preview
```

---

## Controller

Nel controller admin dei siti aggiungere metodo:

```php
public function mobilePreview(Site $site)
```

Il metodo deve caricare:

- site;
- phases ordinate per `sort_order`;
- phases.models3d;
- phases.models3d.anchors;
- phases.models3d.hotspots;
- media se già presente.

Deve passare tutto alla view.

Se i nomi delle relazioni sono diversi nel progetto, adattarsi ai nomi reali.

---

## Pulsante “Anteprima App”

In `sites/index` e, se esiste, in `sites/show`, aggiungere pulsante:

```text
Anteprima App
```

Il pulsante apre:

```text
/admin/sites/{id}/mobile-preview
```

---

## View mobile preview

Creare:

```text
resources/views/admin/sites/mobile-preview.blade.php
```

La view deve usare il layout admin esistente.

La pagina deve avere due colonne:

```text
Colonna sinistra — Simulatore smartphone
Colonna destra — Simulazione AR / Viewer 3D
```

---

## Colonna sinistra — Simulatore smartphone

Mostrare una cornice stile smartphone con:

- cover image del sito;
- nome sito;
- città/provincia;
- descrizione breve;
- timeline fasi storiche;
- scheda fase selezionata;
- pulsante simulato “Avvia AR”;
- lista hotspot della fase/modello selezionato.

La cornice deve sembrare una preview realistica dell’app mobile.

---

## Colonna destra — Viewer 3D / Simulazione AR

Mostrare:

- titolo fase selezionata;
- titolo modello selezionato;
- viewer 3D del modello GLB;
- slider opacità;
- dati ancoraggio;
- lista hotspot cliccabili;
- pulsante “Apri JSON API”;
- pulsante “Copia endpoint API”.

---

## Uso di model-viewer

Usare `model-viewer` per mostrare i GLB nel browser.

Aggiungere nella view o nel layout:

```html
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
```

Usare:

```html
<model-viewer
    id="arModelViewer"
    src=""
    camera-controls
    auto-rotate
    shadow-intensity="1"
    style="width:100%;height:420px;">
</model-viewer>
```

---

## Empty state modello 3D

Se non c’è un modello GLB disponibile per la fase selezionata, mostrare:

```text
Nessun modello 3D disponibile per questa fase.
```

---

## Timeline interattiva

La timeline deve funzionare con JavaScript.

Generare un array JS dai dati PHP con:

- phases;
- models;
- anchors;
- hotspots.

Quando clicco una fase:

- aggiorna titolo fase;
- aggiorna descrizione fase;
- aggiorna modello GLB nel `model-viewer`;
- aggiorna slider opacità;
- aggiorna dati anchor;
- aggiorna lista hotspot;
- aggiorna contenuto smartphone preview.

---

## Slider opacità

Lo slider opacità deve modificare visivamente l’opacità del viewer o del contenitore modello.

Se `model-viewer` non permette opacità diretta del materiale, applicare opacità al contenitore o mostrare una nota visiva.

---

## Card tecnica ancoraggio

Mostrare dati anchor in una card tecnica:

- anchor_type;
- name;
- provider;
- external_anchor_id;
- marker_image;
- marker_width;
- marker_height;
- latitude;
- longitude;
- altitude;
- position_x/y/z;
- rotation_x/y/z;
- scale_x/y/z;
- status;
- is_active.

---

## Pulsanti API

Aggiungere pulsante:

```text
Apri JSON API
```

che apre in nuova scheda:

```text
/api/sites/{id}/ar-content
```

Aggiungere pulsante:

```text
Copia endpoint API
```

che copia negli appunti:

```text
/api/sites/{id}/ar-content
```

---

## Debug contenuti

Aggiungere una sezione **“Debug contenuti”** che segnala:

- fasi senza modelli;
- modelli senza GLB;
- modelli senza anchor;
- anchor non pubblicati;
- hotspot non attivi;
- file GLB mancante o non raggiungibile se verificabile;
- contenuti in draft che non appariranno nell’app.

Questa sezione deve aiutare l’admin a capire perché un contenuto non compare nell’app.

---

## CSS/JS preview

Creare se necessario:

```text
public/css/admin-mobile-preview.css
public/js/admin-mobile-preview.js
```

Oppure integrare nel CSS/JS admin esistente.

Il design deve essere:

- elegante;
- moderno;
- coerente con dashboard;
- responsive;
- card bianche;
- cornice smartphone realistica;
- badge stato;
- sezioni chiare.

---

# Parte 4 — UI/UX App Mobile AR Unity

## Obiettivo

Migliorare la UI/UX dell’app Unity AR rendendola chiara, elegante, immersiva e adatta alla fruizione di beni culturali.

La UI deve comunicare chiaramente:

- quale sito sto guardando;
- quale fase storica sto visualizzando;
- come cambio epoca;
- come regolo trasparenza;
- come apro informazioni;
- cosa fare se il marker non viene riconosciuto.

---

## Stile app

Stile richiesto:

- immersivo;
- minimale;
- culturale;
- moderno;
- elegante;
- leggibile sopra camera AR;
- touch-friendly.

UI sopra camera AR:

- pannelli semi-trasparenti;
- testo leggibile;
- controlli grandi;
- pochi elementi a schermo;
- icone semplici.

Palette consigliata:

```text
nero semi-trasparente
bianco
oro/sabbia per accenti
blu scuro per schermate non AR
```

---

## Schermate app

Migliorare o creare:

```text
SplashScene
HomeScene
SiteListScene
SiteDetailScene opzionale
ARScene
CalibrationScene
```

---

## SplashScene

Mostrare:

- logo/nome app;
- sottotitolo;
- loading leggero.

Testo esempio:

```text
AR Heritage
Ricostruzioni storiche in realtà aumentata
```

---

## HomeScene

Deve avere:

- hero grafico;
- titolo app;
- descrizione breve;
- pulsante “Esplora siti”;
- pulsante “Avvia AR”;
- pulsante “Modalità calibrazione” solo admin/debug.

---

## SiteListScene

Mostrare lista siti da API.

Ogni card sito deve mostrare:

- immagine cover;
- nome sito;
- città;
- descrizione breve;
- badge “AR disponibile”;
- pulsante Apri.

Aggiungere:

- search bar;
- loading state;
- error state;
- empty state.

---

## ARScene UI

La `ARScene` deve avere:

### Top AR Panel

- nome sito;
- fase storica corrente;
- pulsante info;
- pulsante chiudi/indietro.

### Timeline storica

- bottoni orizzontali per fasi;
- fase selezionata evidenziata;
- periodo visibile.

Esempio:

```text
XIII sec. | XVIII sec. | Oggi
```

Quando seleziono una fase:

- cambia modello;
- aggiorna titolo fase;
- aggiorna descrizione;
- mantiene lo stesso ancoraggio se compatibile.

### Opacity Control

- slider trasparenza;
- label:

```text
Reale ↔ Ricostruzione
```

Valori:

```text
0 = solo reale
0.5 = confronto
1 = solo ricostruzione
```

### Instruction Panel

Mostrare messaggi contestuali:

```text
Inquadra il marker
Avvicinati al bene
Modello caricato
Marker perso
```

### Hotspot Info Panel

- titolo hotspot;
- descrizione;
- media se presente;
- pulsante chiudi.

### Overlay

- Loading Overlay;
- Error Overlay.

---

## Hotspot UX

Gli hotspot devono essere:

- piccoli marker 3D o billboard;
- sempre rivolti verso camera;
- cliccabili;
- non invasivi.

Al click:

- apre pannello inferiore;
- mostra titolo;
- mostra testo;
- mostra media_url se disponibile.

---

## Error state app

Gestire graficamente:

- API non raggiungibile;
- contenuto AR non disponibile;
- modello non scaricabile;
- marker non riconosciuto;
- fotocamera non autorizzata;
- posizione non autorizzata;
- nessun sito disponibile.

Ogni errore deve avere:

- titolo breve;
- descrizione;
- pulsante Riprova;
- pulsante Indietro.

---

## CalibrationScene

Migliorare la modalità calibrazione.

Layout richiesto:

### TopBar

- nome sito;
- nome modello;
- anchor ID;
- pulsante salva.

### Transform Panel

- Position X/Y/Z;
- Rotation X/Y/Z;
- Scale;
- step size.

### Controlli rapidi

- avanti/indietro;
- su/giù;
- sinistra/destra;
- ruota +/-;
- scala +/-;
- reset;
- salva.

Mostrare valori correnti in tempo reale.

Al salvataggio:

- mostra loading;
- chiama API calibrate;
- mostra conferma.

---

## Componenti Unity UI

Creare o migliorare:

```text
ARSceneUIController.cs
TimelineView.cs
TimelineButtonView.cs
OpacitySliderView.cs
HotspotInfoPanel.cs
LoadingOverlay.cs
ErrorOverlay.cs
SiteCardView.cs
CalibrationUIController.cs
```

I componenti devono essere riusabili e non contenere troppa logica API.

---

# Parte 5 — Build-as-a-Service GitHub Actions

## Obiettivo

Configurare un sistema Build-as-a-Service con GitHub Actions.

Il sistema deve compilare automaticamente l’app Unity e produrre artifact scaricabili.

---

## Struttura repository attesa

Assumere struttura monorepo:

```text
backend/
unity-app/
.github/workflows/
```

Se la struttura è diversa, adattarsi.

---

## Workflow richiesti

Creare:

```text
.github/workflows/backend-check.yml
.github/workflows/unity-android-build.yml
.github/workflows/release.yml
```

`release.yml` può essere opzionale o base, ma deve essere predisposto.

---

## backend-check.yml

Obiettivo:

- installare dipendenze PHP;
- eseguire `composer install`;
- copiare `.env.example`;
- generare app key;
- controllare route;
- opzionalmente eseguire test.

Trigger:

- push su `main`;
- push su `develop`;
- pull_request;
- workflow_dispatch.

Comandi indicativi:

```bash
cd backend
composer install --no-interaction --prefer-dist
cp .env.example .env
php artisan key:generate
php artisan config:clear
php artisan route:list
```

Se esistono test:

```bash
php artisan test
```

---

## unity-android-build.yml

Obiettivo:

- build Android automatica Unity;
- artifact APK/AAB scaricabile.

Trigger:

- workflow_dispatch;
- push su `main` quando cambiano file in `unity-app/**`.

Input manuali `workflow_dispatch`:

```text
buildType: apk oppure aab
developmentBuild: true/false
apiBaseUrl: URL API backend
```

Secrets GitHub da prevedere:

```text
UNITY_LICENSE
UNITY_EMAIL
UNITY_PASSWORD

ANDROID_KEYSTORE_BASE64 opzionale
ANDROID_KEYSTORE_PASS opzionale
ANDROID_KEYALIAS_NAME opzionale
ANDROID_KEYALIAS_PASS opzionale
```

Output atteso:

```text
unity-app/build/Android/*.apk
unity-app/build/Android/*.aab
```

Artifact name:

```text
ar-cultural-heritage-android
```

---

# Parte 6 — BuildScript Unity

Creare script Unity editor:

```text
unity-app/Assets/Editor/BuildScript.cs
```

Deve contenere metodo statico:

```csharp
public static void BuildAndroid()
```

## Responsabilità di BuildScript.cs

Lo script deve:

- leggere variabili ambiente;
- leggere `buildType` apk/aab;
- leggere `developmentBuild`;
- leggere `AR_API_BASE_URL`;
- configurare scene da build;
- configurare target Android;
- scegliere APK o AAB;
- impostare output path;
- configurare signing se i secrets sono presenti;
- eseguire `BuildPipeline.BuildPlayer`;
- fallire con exit code se la build fallisce.

## Scene da includere

```text
Assets/App/Scenes/SplashScene.unity
Assets/App/Scenes/HomeScene.unity
Assets/App/Scenes/SiteListScene.unity
Assets/App/Scenes/ARScene.unity
Assets/App/Scenes/CalibrationScene.unity
```

Se alcune scene non esistono:

- includere solo quelle presenti;
- loggare warning chiaro;
- non fallire inutilmente se il progetto non ha ancora tutte le scene.

---

# Parte 7 — Configurazione ApiBaseUrl in Build

## Obiettivo

Rendere configurabile `ApiBaseUrl` dell’app Unity in fase di build.

GitHub Actions deve poter passare:

```text
AR_API_BASE_URL
```

e l’app deve usarlo.

## Soluzione preferita

`BuildScript.cs` deve leggere `AR_API_BASE_URL` e scrivere un file:

```text
Assets/App/Resources/app_config.json
```

oppure modificare un asset ScriptableObject:

```text
AppBuildConfig.asset
```

Se esiste già `AppConfig.cs`, adattarlo per leggere la configurazione generata.

L’app deve poter usare:

```csharp
AppConfig.ApiBaseUrl
```

ma il valore deve essere configurabile per ambiente/build.

---

# Parte 8 — Release Workflow Opzionale

Creare:

```text
.github/workflows/release.yml
```

Obiettivo:

- workflow manuale;
- input `version`;
- input `notes`;
- crea GitHub Release;
- allega artifact APK/AAB se disponibile.

Se troppo complesso, preparare un file base commentato e funzionante per release manuale semplice.

---

# Parte 9 — Output finale richiesto a Claude Code

Alla fine del lavoro, Claude Code deve riepilogare:

1. file creati;
2. file modificati;
3. nuove rotte Laravel aggiunte;
4. come testare la dashboard admin;
5. come testare l’emulatore app mobile;
6. come testare l’app Unity;
7. come lanciare GitHub Actions;
8. secrets GitHub necessari;
9. eventuali limiti o TODO.

---

# Criteri di accettazione

Il lavoro è completato quando:

1. La dashboard admin ha UI moderna con sidebar/topbar.
2. Le index admin sono responsive e leggibili.
3. Le form admin sono organizzate in sezioni.
4. Gli stati `draft`, `published`, `archived` sono visualizzati con badge.
5. La gestione upload file è più chiara.
6. Esiste la rotta `/admin/sites/{site}/mobile-preview`.
7. La preview mobile mostra una cornice smartphone.
8. La preview mobile mostra la timeline delle fasi.
9. La preview mobile mostra modello GLB con `model-viewer`.
10. La preview mobile mostra anchor e hotspot.
11. La preview mobile ha pulsante “Apri JSON API”.
12. La preview mobile ha pulsante “Copia endpoint API”.
13. La preview mobile segnala problemi nella sezione debug.
14. L’app Unity ha UI più curata.
15. `ARScene` ha top panel, timeline, slider opacità e instruction panel.
16. Gli hotspot dell’app sono più usabili.
17. `CalibrationScene` ha controlli chiari.
18. Esiste `backend-check.yml`.
19. Esiste `unity-android-build.yml`.
20. Esiste `BuildScript.cs`.
21. GitHub Actions produce artifact APK/AAB scaricabile.
22. `ApiBaseUrl` è configurabile da build.

---

# Prompt operativo breve

Usare questo se serve una versione compatta:

```text
Implementa UI/UX professionale per dashboard Laravel e app Unity AR, aggiungi emulatore app mobile nella dashboard admin e configura Build-as-a-Service con GitHub Actions.

Backend:
migliora layout admin, sidebar, topbar, dashboard, index, form, badge, upload, componenti Blade e CSS. Aggiungi /admin/sites/{site}/mobile-preview con simulatore smartphone, model-viewer GLB, timeline fasi, slider opacità, anchor debug, hotspot, apertura/copia endpoint API e debug contenuti.

App Unity:
migliora Splash, Home, SiteList, ARScene e CalibrationScene. Cura top panel AR, timeline storica, slider trasparenza, instruction panel, hotspot info, loading/error states e controlli calibrazione.

Build:
crea backend-check.yml, unity-android-build.yml, release.yml opzionale e unity-app/Assets/Editor/BuildScript.cs. La build Android deve produrre APK/AAB come artifact scaricabile. ApiBaseUrl deve essere configurabile con AR_API_BASE_URL.

Lavora per step, analizza prima i file esistenti, non rompere codice, non scrivere spiegazioni lunghe, genera codice completo e funzionante. Alla fine riepiloga file creati/modificati, rotte, istruzioni test e secrets GitHub necessari.
```

---

# Ordine consigliato di esecuzione

Chiedere a Claude Code di procedere in questo ordine:

```text
1. Emulatore app mobile + UI dashboard admin
2. UI/UX app Unity
3. GitHub Actions Build-as-a-Service
```

Questo riduce il rischio di modifiche troppo ampie nello stesso passaggio.
