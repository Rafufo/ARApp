<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Services\DetectImageService;
use Illuminate\Http\Request;

class DetectImageSyncController extends Controller
{
    public function __construct(private DetectImageService $detect) {}

    /** Dashboard with status + action buttons. */
    public function index()
    {
        $stats    = $this->detect->stats();
        $training = $this->detect->trainingStatus();
        $sites    = Site::withCount([
            'media as recognition_media_count' => fn ($q) => $q->where('type', 'recognition'),
        ])->orderBy('name')->get();

        return view('admin.detect-image.index', compact('stats', 'training', 'sites'));
    }

    /** Sync a single site. */
    public function syncSite(Site $site)
    {
        $id = $this->detect->syncSite($site);

        if ($id !== null) {
            $this->detect->triggerTraining();
            return back()->with('success', "Sito \"{$site->name}\" sincronizzato (ID: {$id}). Indicizzazione avviata.");
        }

        return back()->with('error', "Sincronizzazione fallita per \"{$site->name}\". Controlla i log e verifica che esista un media di tipo 'recognition'.");
    }

    /** Sync all sites. */
    public function syncAll()
    {
        $results = $this->detect->syncAll();
        $msg = "Sincronizzazione completata: {$results['synced']} sinc., {$results['failed']} errori, {$results['skipped']} saltati.";
        $type = $results['failed'] > 0 ? 'warning' : 'success';

        return back()->with($type, $msg);
    }

    /** Rebuild FAISS index without re-uploading. */
    public function rebuildIndex()
    {
        $ok = $this->detect->triggerTraining();
        return back()->with($ok ? 'success' : 'error',
            $ok ? 'Ricostruzione indice FAISS avviata.' : 'Impossibile avviare il training. DetectImage raggiungibile?');
    }

    /** Status JSON (polled by UI). */
    public function trainingStatus()
    {
        return response()->json($this->detect->trainingStatus());
    }
}
