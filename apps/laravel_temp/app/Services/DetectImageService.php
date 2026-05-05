<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Site;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DetectImageService
{
    private function baseUrl(): string
    {
        return rtrim(AppSetting::get('detect_image_url', 'http://127.0.0.1:8001'), '/');
    }

    // ── Connectivity ──────────────────────────────────────────────────────

    public function ping(): bool
    {
        try {
            $resp = Http::timeout(3)->get($this->baseUrl() . '/health');
            return $resp->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function stats(): array
    {
        try {
            $info = Http::timeout(5)->get($this->baseUrl() . '/api/training/index-info')->json();
            return ['indexed' => $info['total_indexed'] ?? 0, 'online' => true];
        } catch (\Throwable) {
            return ['indexed' => 0, 'online' => false];
        }
    }

    // ── Image management ──────────────────────────────────────────────────

    /**
     * Upload (or update) a site's recognition image to DetectImage.
     * Uses the site slug as the image title for slug-based matching in Unity.
     * Returns the DetectImage image ID on success, null on failure.
     */
    public function syncSite(Site $site): ?int
    {
        // Find recognition media for this site
        $media = $site->media()
            ->where('type', 'recognition')
            ->where('status', 'published')
            ->first();

        if (! $media) {
            Log::info("[DetectImage] No recognition media for site {$site->slug} — skipped");
            return null;
        }

        $filePath = Storage::path($media->file_path);
        if (! file_exists($filePath)) {
            Log::warning("[DetectImage] Recognition media file not found: {$filePath}");
            return null;
        }

        // Delete old record if exists
        if ($site->detect_image_id) {
            $this->deleteImage((int) $site->detect_image_id);
        }

        try {
            $resp = Http::timeout(30)
                ->attach('file', fopen($filePath, 'r'), basename($filePath))
                ->post($this->baseUrl() . '/api/images/upload', [
                    'title'       => $site->slug,
                    'description' => $site->short_description ?? '',
                    'location'    => $site->city ?? '',
                ]);

            if (! $resp->successful()) {
                Log::error("[DetectImage] Upload failed for {$site->slug}: " . $resp->body());
                return null;
            }

            $imageId = $resp->json('id');
            $site->update([
                'detect_image_id'        => $imageId,
                'detect_image_synced_at' => now(),
            ]);

            Log::info("[DetectImage] Synced site {$site->slug} → image_id={$imageId}");
            return $imageId;

        } catch (\Throwable $e) {
            Log::error("[DetectImage] Exception syncing {$site->slug}: " . $e->getMessage());
            return null;
        }
    }

    /** Sync all published sites that have recognition media. */
    public function syncAll(): array
    {
        $sites   = Site::where('status', 'published')->get();
        $results = ['synced' => 0, 'failed' => 0, 'skipped' => 0];

        foreach ($sites as $site) {
            $id = $this->syncSite($site);
            if ($id !== null)       $results['synced']++;
            elseif ($site->media()->where('type', 'recognition')->exists()) $results['failed']++;
            else                    $results['skipped']++;
        }

        // Rebuild FAISS index after bulk upload
        if ($results['synced'] > 0) {
            $this->triggerTraining();
        }

        return $results;
    }

    public function deleteImage(int $imageId): void
    {
        try {
            Http::timeout(10)->delete($this->baseUrl() . "/api/images/{$imageId}");
        } catch (\Throwable $e) {
            Log::warning("[DetectImage] Delete image {$imageId} failed: " . $e->getMessage());
        }
    }

    public function triggerTraining(): bool
    {
        try {
            $resp = Http::timeout(10)->post($this->baseUrl() . '/api/training/start');
            return $resp->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function trainingStatus(): array
    {
        try {
            return Http::timeout(5)->get($this->baseUrl() . '/api/training/status')->json() ?? [];
        } catch (\Throwable) {
            return ['status' => 'unknown'];
        }
    }
}
