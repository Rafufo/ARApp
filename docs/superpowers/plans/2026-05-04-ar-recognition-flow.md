# AR Recognition Flow — Dual Mode Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Integrate DetectImage AI recognition into the Unity AR app so the user points the camera at a monument, the app identifies it, and either shows AR 3D reconstruction options (if `has_ar_content = true`) or an info card.

**Architecture:** Unity captures a camera JPEG frame and POSTs it to the DetectImage FastAPI backend; on a successful match the app queries the Laravel backend by site slug to get site data + AR content; `has_ar_content` boolean on `sites` table discriminates AR mode vs info-only mode. A new `RecognitionScene` in Unity handles the full pre-AR flow.

**Tech Stack:** Laravel 13 / PHP 8.5 (backend), Unity C# / ARFoundation (client), DetectImage FastAPI+FAISS (recognition), Newtonsoft.Json, UnityWebRequest multipart

---

## File Map

### Laravel (modify)
- `database/migrations/2026_05_04_200000_add_has_ar_content_to_sites.php` — new migration
- `app/Models/Site.php` — add `has_ar_content` to fillable + casts
- `app/Http/Requests/StoreSiteRequest.php` — add `has_ar_content` rule
- `app/Http/Requests/UpdateSiteRequest.php` — add `has_ar_content` rule
- `app/Http/Resources/SiteResource.php` — expose `has_ar_content`
- `app/Http/Controllers/Api/SiteApiController.php` — add `bySlug` method
- `routes/api.php` — add `by-slug` route
- `resources/views/admin/sites/create.blade.php` — add checkbox
- `resources/views/admin/sites/edit.blade.php` — add checkbox
- `resources/views/admin/sites/index.blade.php` — add AR column

### Laravel (new)
- `tests/Feature/SiteBySlugTest.php`

### Unity (modify)
- `Assets/App/Scripts/Config/AppConfig.cs` — DetectImage config constants
- `Assets/App/Scripts/AR/ARStateManager.cs` — new states
- `Assets/App/Scripts/Data/SiteDto.cs` — add `has_ar_content`
- `Assets/App/Scripts/Api/ApiClient.cs` — `RecognizeAsync`, `GetSiteBySlugAsync`
- `Assets/App/Scripts/Models/SiteRepository.cs` — `CurrentPhaseId`, `SetCurrentPhase`
- `Assets/App/Scripts/AR/ARSceneBootstrap.cs` — filter to single phase

### Unity (new)
- `Assets/App/Scripts/Data/RecognitionResultDto.cs`
- `Assets/App/Scripts/AR/RecognitionController.cs`
- `Assets/App/Scripts/UI/SiteInfoPanel.cs`
- `Assets/App/Scripts/UI/PhaseCardView.cs`
- `Assets/App/Scripts/UI/ReconstructionPanel.cs`

---

## Task 1: Migration — add `has_ar_content` to sites

**Files:**
- Create: `apps/laravel_temp/database/migrations/2026_05_04_200000_add_has_ar_content_to_sites.php`

- [ ] **Step 1: Create migration file**

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->boolean('has_ar_content')->default(false)->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn('has_ar_content');
        });
    }
};
```

- [ ] **Step 2: Run migration**

```
cd apps/laravel_temp
php artisan migrate
```

Expected output: `2026_05_04_200000_add_has_ar_content_to_sites ......... DONE`

- [ ] **Step 3: Commit**

```
git add database/migrations/2026_05_04_200000_add_has_ar_content_to_sites.php
git commit -m "feat: add has_ar_content boolean to sites table"
```

---

## Task 2: Site model + form requests

**Files:**
- Modify: `apps/laravel_temp/app/Models/Site.php`
- Modify: `apps/laravel_temp/app/Http/Requests/StoreSiteRequest.php`
- Modify: `apps/laravel_temp/app/Http/Requests/UpdateSiteRequest.php`

- [ ] **Step 1: Add `has_ar_content` to Site model**

In `app/Models/Site.php`, update `$fillable` and `$casts`:

```php
protected $fillable = [
    'uuid', 'name', 'slug', 'short_description', 'description',
    'historical_notes', 'address', 'city', 'province', 'region',
    'country', 'latitude', 'longitude', 'altitude', 'cover_image',
    'status', 'sort_order', 'has_ar_content', 'created_by', 'updated_by',
];

protected $casts = [
    'latitude'        => 'float',
    'longitude'       => 'float',
    'altitude'        => 'float',
    'has_ar_content'  => 'boolean',
];
```

- [ ] **Step 2: Add validation to StoreSiteRequest**

Add to the `rules()` array in `app/Http/Requests/StoreSiteRequest.php`:

```php
'has_ar_content' => 'nullable|boolean',
```

- [ ] **Step 3: Add validation to UpdateSiteRequest**

Open `app/Http/Requests/UpdateSiteRequest.php`. Add to rules():

```php
'has_ar_content' => 'nullable|boolean',
```

- [ ] **Step 4: Verify via tinker**

```
php artisan tinker --execute="echo App\Models\Site::find(1)->has_ar_content ? 'ok' : 'false';"
```

Expected: `false` (default)

- [ ] **Step 5: Commit**

```
git add app/Models/Site.php app/Http/Requests/StoreSiteRequest.php app/Http/Requests/UpdateSiteRequest.php
git commit -m "feat: expose has_ar_content in Site model and validation"
```

---

## Task 3: API — SiteResource + bySlug endpoint

**Files:**
- Modify: `apps/laravel_temp/app/Http/Resources/SiteResource.php`
- Modify: `apps/laravel_temp/app/Http/Controllers/Api/SiteApiController.php`
- Modify: `apps/laravel_temp/routes/api.php`
- Create: `apps/laravel_temp/tests/Feature/SiteBySlugTest.php`

- [ ] **Step 1: Write failing test**

Create `tests/Feature/SiteBySlugTest.php`:

```php
<?php
namespace Tests\Feature;

use App\Models\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteBySlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_site_by_slug(): void
    {
        Site::factory()->create([
            'slug'           => 'chiesa-test',
            'name'           => 'Chiesa Test',
            'status'         => 'published',
            'has_ar_content' => true,
        ]);

        $response = $this->getJson('/api/sites/by-slug/chiesa-test');

        $response->assertStatus(200)
                 ->assertJsonPath('data.slug', 'chiesa-test')
                 ->assertJsonPath('data.has_ar_content', true);
    }

    public function test_returns_404_for_unknown_slug(): void
    {
        $this->getJson('/api/sites/by-slug/nonexistent')
             ->assertStatus(404);
    }

    public function test_has_ar_content_field_in_index(): void
    {
        Site::factory()->create(['status' => 'published', 'has_ar_content' => false]);

        $this->getJson('/api/sites')
             ->assertStatus(200)
             ->assertJsonPath('data.0.has_ar_content', false);
    }
}
```

- [ ] **Step 2: Run test — verify it fails**

```
php artisan test tests/Feature/SiteBySlugTest.php
```

Expected: FAIL (route not found, field missing)

- [ ] **Step 3: Add `has_ar_content` to SiteResource**

In `app/Http/Resources/SiteResource.php`, add to the return array:

```php
'has_ar_content'    => (bool) $this->has_ar_content,
```

Full updated `toArray`:

```php
public function toArray($request): array
{
    return [
        'id'                => $this->id,
        'name'              => $this->name,
        'slug'              => $this->slug,
        'short_description' => $this->short_description,
        'cover_image_url'   => $this->cover_image_url,
        'city'              => $this->city,
        'province'          => $this->province,
        'region'            => $this->region,
        'country'           => $this->country,
        'latitude'          => $this->latitude,
        'longitude'         => $this->longitude,
        'altitude'          => $this->altitude,
        'has_ar_content'    => (bool) $this->has_ar_content,
    ];
}
```

- [ ] **Step 4: Add `bySlug` method to SiteApiController**

Add to `app/Http/Controllers/Api/SiteApiController.php`:

```php
public function bySlug(string $slug)
{
    $site = Site::published()->where('slug', $slug)->firstOrFail();
    return new SiteResource($site);
}
```

- [ ] **Step 5: Register route**

In `routes/api.php`, add before the generic `{id}` route to avoid conflict:

```php
Route::get('/sites/by-slug/{slug}', [SiteApiController::class, 'bySlug']);
```

- [ ] **Step 6: Run tests — verify they pass**

```
php artisan test tests/Feature/SiteBySlugTest.php
```

Expected: 3 tests pass

- [ ] **Step 7: Create Site factory if missing**

Check if `database/factories/SiteFactory.php` exists. If not, create it:

```php
<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SiteFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->city();
        return [
            'name'            => $name,
            'slug'            => Str::slug($name),
            'status'          => 'published',
            'has_ar_content'  => false,
            'sort_order'      => 0,
        ];
    }
}
```

Also add `HasFactory` to `Site` model if missing:
```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
// inside class:
use HasFactory;
```

Re-run tests.

- [ ] **Step 8: Manual smoke test**

```
curl http://127.0.0.1:8000/api/sites/by-slug/chiesa-san-francesco
```

Expected: JSON with `has_ar_content: false`

- [ ] **Step 9: Commit**

```
git add app/Http/Resources/SiteResource.php app/Http/Controllers/Api/SiteApiController.php routes/api.php tests/Feature/SiteBySlugTest.php database/factories/SiteFactory.php
git commit -m "feat: add has_ar_content to SiteResource and bySlug API endpoint"
```

---

## Task 4: Admin — has_ar_content in backoffice

**Files:**
- Modify: `apps/laravel_temp/resources/views/admin/sites/create.blade.php`
- Modify: `apps/laravel_temp/resources/views/admin/sites/edit.blade.php`
- Modify: `apps/laravel_temp/resources/views/admin/sites/index.blade.php`

- [ ] **Step 1: Add checkbox to create form**

In `resources/views/admin/sites/create.blade.php`, add before the closing `</div>` of the row (after the sort_order field):

```blade
        <div class="col-md-4">
            <div class="form-check mt-4">
                <input type="checkbox" name="has_ar_content" class="form-check-input" value="1" {{ old('has_ar_content') ? 'checked' : '' }}>
                <label class="form-check-label">Contenuti AR 3D disponibili</label>
            </div>
        </div>
```

- [ ] **Step 2: Add checkbox to edit form**

In `resources/views/admin/sites/edit.blade.php`, add in the same position:

```blade
        <div class="col-md-4">
            <div class="form-check mt-4">
                <input type="checkbox" name="has_ar_content" class="form-check-input" value="1" {{ old('has_ar_content', $site->has_ar_content) ? 'checked' : '' }}>
                <label class="form-check-label">Contenuti AR 3D disponibili</label>
            </div>
        </div>
```

- [ ] **Step 3: Add AR column to sites index**

In `resources/views/admin/sites/index.blade.php`, add `<th>AR 3D</th>` to the header and `<td>{{ $site->has_ar_content ? '✓' : '—' }}</td>` to the row.

- [ ] **Step 4: Test in browser**

Open `http://127.0.0.1:8000/admin/sites/1/edit`, tick "Contenuti AR 3D disponibili", save.
Run: `curl http://127.0.0.1:8000/api/sites/by-slug/chiesa-san-francesco`
Expected: `"has_ar_content": true`

- [ ] **Step 5: Commit**

```
git add resources/views/admin/sites/create.blade.php resources/views/admin/sites/edit.blade.php resources/views/admin/sites/index.blade.php
git commit -m "feat: has_ar_content toggle in admin site forms"
```

---

## Task 5: Unity — AppConfig + ARAppState

**Files:**
- Modify: `apps/unity/Assets/App/Scripts/Config/AppConfig.cs`
- Modify: `apps/unity/Assets/App/Scripts/AR/ARStateManager.cs`

- [ ] **Step 1: Add DetectImage constants to AppConfig**

Replace the full content of `Assets/App/Scripts/Config/AppConfig.cs`:

```csharp
namespace App.Config
{
    public static class AppConfig
    {
        public const string ApiBaseUrl              = "http://127.0.0.1:8000/api";
        public const string DetectImageBaseUrl      = "http://127.0.0.1:8001";
        public const float  RecognitionThreshold    = 0.75f;
        public const float  RecognitionGrayZone     = 0.10f;   // threshold - grayZone = "forse"
        public const int    RecognitionAutoInterval = 0;        // 0 = manual, >0 = seconds
        public const int    RecognitionMaxImageSize = 640;      // px long side
        public const float  DefaultModelOpacity     = 1.0f;
        public const int    RequestTimeoutSeconds   = 30;
        public const float  CameraProximityThreshold = 5000f;
        public const float  CalibrationStep          = 0.01f;
        public const float  CalibrationRotationStep  = 5f;
        public const float  CalibrationScaleStep     = 0.05f;
    }
}
```

- [ ] **Step 2: Add new states to ARAppState enum**

In `Assets/App/Scripts/AR/ARStateManager.cs`, update the enum:

```csharp
public enum ARAppState
{
    Loading,
    Scanning,        // RecognitionScene: capturing frame
    Recognizing,     // RecognitionScene: waiting for API responses
    NotRecognized,   // RecognitionScene: below threshold
    InfoVisible,     // RecognitionScene: info-only mode shown
    WaitingForMarker,
    MarkerFound,
    ContentVisible,
    MarkerLost,
    Error
}
```

- [ ] **Step 3: Commit**

```
git add Assets/App/Scripts/Config/AppConfig.cs Assets/App/Scripts/AR/ARStateManager.cs
git commit -m "feat: DetectImage config constants and recognition states"
```

---

## Task 6: Unity — RecognitionResultDto + SiteDto update

**Files:**
- Create: `apps/unity/Assets/App/Scripts/Data/RecognitionResultDto.cs`
- Modify: `apps/unity/Assets/App/Scripts/Data/SiteDto.cs`

- [ ] **Step 1: Create RecognitionResultDto**

Create `Assets/App/Scripts/Data/RecognitionResultDto.cs`:

```csharp
using System;
using System.Collections.Generic;

namespace App.Data
{
    [Serializable]
    public class RecognitionImageDto
    {
        public int    id;
        public string title;
    }

    [Serializable]
    public class RecognitionMatchDto
    {
        public RecognitionImageDto image;
        public float               similarity;
    }

    [Serializable]
    public class RecognitionResultDto
    {
        public string                    query_id;
        public List<RecognitionMatchDto> matches;
        public int                       total_indexed;
    }
}
```

- [ ] **Step 2: Add `has_ar_content` to SiteDto**

In `Assets/App/Scripts/Data/SiteDto.cs`, add the field after `altitude`:

```csharp
public bool has_ar_content;
```

Full file:

```csharp
using System;

namespace App.Data
{
    [Serializable]
    public class SiteDto
    {
        public int    id;
        public string name;
        public string slug;
        public string short_description;
        public string cover_image_url;
        public string city;
        public string province;
        public string region;
        public string country;
        public double latitude;
        public double longitude;
        public double altitude;
        public bool   has_ar_content;
    }
}
```

- [ ] **Step 3: Commit**

```
git add Assets/App/Scripts/Data/RecognitionResultDto.cs Assets/App/Scripts/Data/SiteDto.cs
git commit -m "feat: RecognitionResultDto and has_ar_content on SiteDto"
```

---

## Task 7: Unity — ApiClient new methods

**Files:**
- Modify: `apps/unity/Assets/App/Scripts/Api/ApiClient.cs`

- [ ] **Step 1: Add `PostMultipartAsync` coroutine helper**

Inside `ApiClient`, after the `PostCoroutine` method, add:

```csharp
private async Task<string> PostMultipartAsync(string url, byte[] imageBytes, string filename = "image.jpg")
{
    var tcs = new TaskCompletionSource<string>();
    StartCoroutine(PostMultipartCoroutine(url, imageBytes, filename, tcs));
    return await tcs.Task;
}

private IEnumerator PostMultipartCoroutine(string url, byte[] imageBytes, string filename,
    TaskCompletionSource<string> tcs)
{
    var form = new WWWForm();
    form.AddBinaryData("file", imageBytes, filename, "image/jpeg");

    using var req = UnityWebRequest.Post(url, form);
    req.timeout = AppConfig.RequestTimeoutSeconds;
    req.SetRequestHeader("Accept", "application/json");

    yield return req.SendWebRequest();

    if (req.result == UnityWebRequest.Result.Success)
        tcs.SetResult(req.downloadHandler.text);
    else
    {
        var msg = $"POST {url} — {req.responseCode}: {req.error}";
        Debug.LogError(msg);
        tcs.SetException(new ApiException(msg, req.responseCode));
    }
}
```

- [ ] **Step 2: Add `RecognizeAsync` public method**

In the `// ── public API ──` section of `ApiClient`, add:

```csharp
public async Task<RecognitionResultDto> RecognizeAsync(byte[] jpegBytes, float threshold = 0.0f)
{
    var url = $"{AppConfig.DetectImageBaseUrl}/api/query/?top_k=1&threshold={threshold.ToString("F2", System.Globalization.CultureInfo.InvariantCulture)}";
    var json = await PostMultipartAsync(url, jpegBytes);
    return Deserialize<RecognitionResultDto>(json);
}
```

- [ ] **Step 3: Add `GetSiteBySlugAsync` public method**

In the public API section, add:

```csharp
public async Task<SiteDto> GetSiteBySlugAsync(string slug)
{
    var json = await GetAsync(Url($"/sites/by-slug/{slug}"));
    var wrapper = Deserialize<SiteDetailResponseWrapper>(json);
    return wrapper?.data;
}
```

- [ ] **Step 4: Add required using statements at top of file**

Ensure `using App.Data;` is present (it already is).

- [ ] **Step 5: Verify Unity compilation**

Open Unity Editor. Check the Console for compile errors. Fix any.

- [ ] **Step 6: Commit**

```
git add Assets/App/Scripts/Api/ApiClient.cs
git commit -m "feat: RecognizeAsync and GetSiteBySlugAsync in ApiClient"
```

---

## Task 8: Unity — SiteRepository extensions

**Files:**
- Modify: `apps/unity/Assets/App/Scripts/Models/SiteRepository.cs`

- [ ] **Step 1: Add `CurrentPhaseId` and `SetCurrentPhase`**

In `SiteRepository.cs`, add after `private int _currentSiteId = -1;`:

```csharp
private int _currentPhaseId = -1;
```

Add after `SetCurrentSite`:

```csharp
public void SetCurrentPhase(int phaseId) => _currentPhaseId = phaseId;
public int  GetCurrentPhaseId()          => _currentPhaseId;
```

- [ ] **Step 2: Add `GetSiteBySlugAsync`**

In the public API section, add:

```csharp
public async Task<SiteDto> GetSiteBySlugAsync(string slug)
{
    return await ApiClient.Instance.GetSiteBySlugAsync(slug);
}
```

- [ ] **Step 3: Update `ClearAll` to reset phase**

In `ClearAll()`, add:

```csharp
_currentPhaseId = -1;
```

- [ ] **Step 4: Verify Unity compilation — no errors**

- [ ] **Step 5: Commit**

```
git add Assets/App/Scripts/Models/SiteRepository.cs
git commit -m "feat: CurrentPhaseId and GetSiteBySlugAsync in SiteRepository"
```

---

## Task 9: Unity — RecognitionController

**Files:**
- Create: `apps/unity/Assets/App/Scripts/AR/RecognitionController.cs`

- [ ] **Step 1: Create RecognitionController**

Create `Assets/App/Scripts/AR/RecognitionController.cs`:

```csharp
using System;
using System.Threading.Tasks;
using App.Config;
using App.Data;
using App.Models;
using App.UI;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.AR
{
    public class RecognitionController : MonoBehaviour
    {
        [Header("Camera")]
        public Camera       previewCamera;

        [Header("UI")]
        public Button          scanButton;
        public GameObject      scanningOverlay;
        public GameObject      notRecognizedOverlay;
        public GameObject      maybeOverlay;
        public Button          maybeConfirmButton;
        public TMPro.TMP_Text  maybeLabel;
        public SiteInfoPanel   siteInfoPanel;
        public ReconstructionPanel reconstructionPanel;

        private bool      _isScanning;
        private SiteDto   _pendingMaybeSite;

        private void Start()
        {
            scanButton?.onClick.AddListener(OnScanTapped);
            maybeConfirmButton?.onClick.AddListener(OnMaybeConfirmed);

            SetOverlay(false, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);

            if (AppConfig.RecognitionAutoInterval > 0)
                InvokeRepeating(nameof(OnScanTapped), 1f, AppConfig.RecognitionAutoInterval);
        }

        private void OnScanTapped()
        {
            if (_isScanning) return;
            _ = RunRecognitionAsync();
        }

        private async Task RunRecognitionAsync()
        {
            _isScanning = true;
            SetOverlay(true, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);

            try
            {
                var jpeg = CaptureFrameJpeg();
                ARStateManager.Instance.SetState(ARAppState.Recognizing);

                var result = await ApiClient.Instance.RecognizeAsync(jpeg, 0f);

                if (result?.matches == null || result.matches.Count == 0)
                {
                    ShowNotRecognized();
                    return;
                }

                var best = result.matches[0];
                float similarity = best.similarity;
                string slug = best.image?.title;

                if (string.IsNullOrEmpty(slug))
                {
                    ShowNotRecognized();
                    return;
                }

                if (similarity >= AppConfig.RecognitionThreshold)
                {
                    await HandleMatchAsync(slug);
                }
                else if (similarity >= AppConfig.RecognitionThreshold - AppConfig.RecognitionGrayZone)
                {
                    ShowMaybe(slug, similarity);
                }
                else
                {
                    ShowNotRecognized();
                }
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Recognition] {ex.Message}");
                ARStateManager.Instance.SetState(ARAppState.Error);
                ShowNotRecognized();
            }
            finally
            {
                _isScanning = false;
                SetOverlay(false, false, false);
            }
        }

        private async Task HandleMatchAsync(string slug)
        {
            try
            {
                var site = await SiteRepository.Instance.GetSiteBySlugAsync(slug);
                if (site == null)
                {
                    ShowNotRecognized();
                    return;
                }

                SiteRepository.Instance.SetCurrentSite(site.id);

                if (site.has_ar_content)
                {
                    var arContent = await SiteRepository.Instance.LoadArContentAsync(site.id);
                    if (arContent?.phases == null || arContent.phases.Count == 0)
                    {
                        Debug.LogWarning("[Recognition] has_ar_content=true but no phases — falling back to info");
                        ShowInfoPanel(site);
                        return;
                    }
                    reconstructionPanel?.Show(site, arContent.phases);
                    ARStateManager.Instance.SetState(ARAppState.Recognizing);
                }
                else
                {
                    ShowInfoPanel(site);
                }
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Recognition] HandleMatch: {ex.Message}");
                ShowNotRecognized();
            }
        }

        private void ShowInfoPanel(SiteDto site)
        {
            siteInfoPanel?.Show(site);
            ARStateManager.Instance.SetState(ARAppState.InfoVisible);
        }

        private void ShowNotRecognized()
        {
            ARStateManager.Instance.SetState(ARAppState.NotRecognized);
            SetOverlay(false, true, false);
            Invoke(nameof(HideNotRecognized), 2.5f);
        }

        private void HideNotRecognized()
        {
            SetOverlay(false, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);
        }

        private void ShowMaybe(string slug, float similarity)
        {
            _pendingMaybeSite = new SiteDto { slug = slug };
            if (maybeLabel != null)
                maybeLabel.text = $"Forse: {slug}? ({similarity:P0})";
            SetOverlay(false, false, true);
        }

        private void OnMaybeConfirmed()
        {
            if (_pendingMaybeSite == null) return;
            SetOverlay(false, false, false);
            _ = HandleMatchAsync(_pendingMaybeSite.slug);
            _pendingMaybeSite = null;
        }

        private void SetOverlay(bool scanning, bool notRecognized, bool maybe)
        {
            scanningOverlay?.SetActive(scanning);
            notRecognizedOverlay?.SetActive(notRecognized);
            maybeOverlay?.SetActive(maybe);
        }

        private byte[] CaptureFrameJpeg()
        {
            int size = AppConfig.RecognitionMaxImageSize;
            var rt   = RenderTexture.GetTemporary(size, size, 0, RenderTextureFormat.ARGB32);

            if (previewCamera != null)
            {
                previewCamera.targetTexture = rt;
                previewCamera.Render();
                previewCamera.targetTexture = null;
            }

            RenderTexture.active = rt;
            var tex = new Texture2D(size, size, TextureFormat.RGB24, false);
            tex.ReadPixels(new Rect(0, 0, size, size), 0, 0);
            tex.Apply();
            RenderTexture.active = null;
            RenderTexture.ReleaseTemporary(rt);

            return tex.EncodeToJPG(85);
        }
    }
}
```

- [ ] **Step 2: Verify Unity compilation — no errors**

- [ ] **Step 3: Commit**

```
git add Assets/App/Scripts/AR/RecognitionController.cs
git commit -m "feat: RecognitionController — AI scan, dual-mode dispatch"
```

---

## Task 10: Unity — SiteInfoPanel

**Files:**
- Create: `apps/unity/Assets/App/Scripts/UI/SiteInfoPanel.cs`

- [ ] **Step 1: Create SiteInfoPanel**

Create `Assets/App/Scripts/UI/SiteInfoPanel.cs`:

```csharp
using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class SiteInfoPanel : MonoBehaviour
    {
        [Header("UI References")]
        public TMP_Text   siteName;
        public TMP_Text   siteDescription;
        public TMP_Text   siteCity;
        public RawImage   coverImage;
        public Button     closeButton;

        private void Awake()
        {
            closeButton?.onClick.AddListener(Hide);
            gameObject.SetActive(false);
        }

        public void Show(SiteDto site)
        {
            if (siteName        != null) siteName.text        = site.name ?? "";
            if (siteDescription != null) siteDescription.text = site.short_description ?? "";
            if (siteCity        != null) siteCity.text        = site.city ?? "";

            gameObject.SetActive(true);

            if (!string.IsNullOrEmpty(site.cover_image_url) && coverImage != null)
                StartCoroutine(LoadImageCoroutine(site.cover_image_url));
        }

        public void Hide() => gameObject.SetActive(false);

        private System.Collections.IEnumerator LoadImageCoroutine(string url)
        {
            using var req = UnityEngine.Networking.UnityWebRequestTexture.GetTexture(url);
            yield return req.SendWebRequest();
            if (req.result == UnityEngine.Networking.UnityWebRequest.Result.Success && coverImage != null)
                coverImage.texture = ((UnityEngine.Networking.DownloadHandlerTexture)req.downloadHandler).texture;
        }
    }
}
```

- [ ] **Step 2: Verify compilation**

- [ ] **Step 3: Commit**

```
git add Assets/App/Scripts/UI/SiteInfoPanel.cs
git commit -m "feat: SiteInfoPanel for info-only mode"
```

---

## Task 11: Unity — PhaseCardView + ReconstructionPanel

**Files:**
- Create: `apps/unity/Assets/App/Scripts/UI/PhaseCardView.cs`
- Create: `apps/unity/Assets/App/Scripts/UI/ReconstructionPanel.cs`

- [ ] **Step 1: Create PhaseCardView**

Create `Assets/App/Scripts/UI/PhaseCardView.cs`:

```csharp
using System;
using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class PhaseCardView : MonoBehaviour
    {
        public TMP_Text phaseTitle;
        public TMP_Text phasePeriod;
        public Button   selectButton;
        public Image    colorAccent;

        public void Setup(HistoricalPhaseDto phase, Action<int> onSelected)
        {
            if (phaseTitle  != null) phaseTitle.text  = phase.title ?? "";
            if (phasePeriod != null) phasePeriod.text  = phase.period_label ?? "";

            if (colorAccent != null && !string.IsNullOrEmpty(phase.color))
            {
                if (ColorUtility.TryParseHtmlString(phase.color, out var col))
                    colorAccent.color = col;
            }

            selectButton?.onClick.AddListener(() => onSelected(phase.id));
        }
    }
}
```

- [ ] **Step 2: Create ReconstructionPanel**

Create `Assets/App/Scripts/UI/ReconstructionPanel.cs`:

```csharp
using System.Collections.Generic;
using App.Data;
using App.Models;
using TMPro;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.UI
{
    public class ReconstructionPanel : MonoBehaviour
    {
        [Header("UI References")]
        public TMP_Text   siteName;
        public TMP_Text   siteDescription;
        public Transform  phaseListContainer;
        public GameObject phaseCardPrefab;
        public Button     closeButton;

        private void Awake()
        {
            closeButton?.onClick.AddListener(Hide);
            gameObject.SetActive(false);
        }

        public void Show(SiteDto site, List<HistoricalPhaseDto> phases)
        {
            if (siteName        != null) siteName.text        = site.name ?? "";
            if (siteDescription != null) siteDescription.text = site.short_description ?? "";

            if (phaseListContainer != null)
            {
                foreach (Transform child in phaseListContainer)
                    Destroy(child.gameObject);

                foreach (var phase in phases)
                {
                    var go   = Instantiate(phaseCardPrefab, phaseListContainer);
                    var card = go.GetComponent<PhaseCardView>();
                    card?.Setup(phase, OnPhaseSelected);
                }
            }

            gameObject.SetActive(true);
        }

        public void Hide() => gameObject.SetActive(false);

        private void OnPhaseSelected(int phaseId)
        {
            SiteRepository.Instance.SetCurrentPhase(phaseId);
            SceneManager.LoadScene("ARScene");
        }
    }
}
```

- [ ] **Step 3: Verify compilation**

- [ ] **Step 4: Commit**

```
git add Assets/App/Scripts/UI/PhaseCardView.cs Assets/App/Scripts/UI/ReconstructionPanel.cs
git commit -m "feat: PhaseCardView and ReconstructionPanel for phase selection"
```

---

## Task 12: Unity — ARSceneBootstrap single-phase mode

**Files:**
- Modify: `apps/unity/Assets/App/Scripts/AR/ARSceneBootstrap.cs`

- [ ] **Step 1: Filter phases by CurrentPhaseId**

In `ARSceneBootstrap.cs`, replace the line:

```csharp
var content = await SiteRepository.Instance.LoadArContentAsync(siteId);
```

with the block below that filters to the selected phase when one is set:

```csharp
var content = await SiteRepository.Instance.LoadArContentAsync(siteId);
if (content == null)
    throw new Exception("Contenuto AR vuoto per siteId " + siteId);

// Filter to selected phase if set
int selectedPhaseId = SiteRepository.Instance.GetCurrentPhaseId();
if (selectedPhaseId > 0 && content.phases != null)
{
    var selectedPhase = content.phases.Find(p => p.id == selectedPhaseId);
    if (selectedPhase != null)
        content = new App.Data.ArContentResponseDto
        {
            site   = content.site,
            phases = new System.Collections.Generic.List<App.Data.HistoricalPhaseDto> { selectedPhase }
        };
    else
        Debug.LogWarning($"[Bootstrap] Phase {selectedPhaseId} not found — loading all phases");
}
```

Also remove the duplicate null check that was right after (original line 45):
```csharp
if (content == null)
    throw new Exception("Contenuto AR vuoto per siteId " + siteId);
```

- [ ] **Step 2: Add "Cambia ricostruzione" button support to ARSceneUIController**

In `Assets/App/Scripts/UI/ARSceneUIController.cs`, add a public method (wire button in Inspector):

```csharp
public void OnChangeReconstruction()
{
    SiteRepository.Instance.SetCurrentPhase(-1);
    UnityEngine.SceneManagement.SceneManager.LoadScene("RecognitionScene");
}
```

- [ ] **Step 3: Verify compilation in Unity Editor**

- [ ] **Step 4: Commit**

```
git add Assets/App/Scripts/AR/ARSceneBootstrap.cs Assets/App/Scripts/UI/ARSceneUIController.cs
git commit -m "feat: ARSceneBootstrap loads single selected phase; add change-reconstruction button"
```

---

## Self-Review

**Spec coverage check:**
- ✅ `has_ar_content` DB field → Task 1
- ✅ Admin toggle → Task 4
- ✅ `by-slug` API endpoint → Task 3
- ✅ DetectImage config in AppConfig → Task 5
- ✅ New AR states → Task 5
- ✅ `RecognitionResultDto` → Task 6
- ✅ `has_ar_content` in SiteDto → Task 6
- ✅ `RecognizeAsync` + `GetSiteBySlugAsync` in ApiClient → Task 7
- ✅ `CurrentPhaseId` / `SetCurrentPhase` in SiteRepository → Task 8
- ✅ `RecognitionController` (scan, dual-mode, gray zone, error handling) → Task 9
- ✅ `SiteInfoPanel` → Task 10
- ✅ `ReconstructionPanel` + `PhaseCardView` → Task 11
- ✅ ARSceneBootstrap single-phase filter → Task 12
- ✅ "Cambia ricostruzione" button → Task 12
- ✅ Offline cache: already in `SiteRepository.LoadArContentAsync` (_arContentCache)
- ✅ `_isScanning` flag → Task 9 (`RecognitionController`)
- ✅ Gray zone "Forse" → Task 9

**Placeholder scan:** no TBD, no TODO, all code blocks complete.

**Type consistency:** `SiteDto`, `HistoricalPhaseDto`, `RecognitionResultDto`, `ArContentResponseDto` all consistent across tasks. `ARAppState.Scanning/Recognizing/NotRecognized/InfoVisible` added in Task 5 and used in Task 9.
