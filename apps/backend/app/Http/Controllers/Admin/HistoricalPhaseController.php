<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHistoricalPhaseRequest;
use App\Http\Requests\UpdateHistoricalPhaseRequest;
use App\Models\HistoricalPhase;
use App\Models\Site;
use Illuminate\Support\Str;

class HistoricalPhaseController extends Controller
{
    public function index()
    {
        $phases = HistoricalPhase::with('site')->orderBy('site_id')->orderBy('sort_order')->paginate(20);
        return view('admin.historical_phases.index', compact('phases'));
    }

    public function create()
    {
        $sites = Site::orderBy('name')->pluck('name', 'id');
        return view('admin.historical_phases.create', compact('sites'));
    }

    public function store(StoreHistoricalPhaseRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        HistoricalPhase::create($data);

        return redirect()->route('admin.historical-phases.index')->with('success', 'Fase storica creata.');
    }

    public function show(HistoricalPhase $historicalPhase)
    {
        return view('admin.historical_phases.show', compact('historicalPhase'));
    }

    public function edit(HistoricalPhase $historicalPhase)
    {
        $sites = Site::orderBy('name')->pluck('name', 'id');
        return view('admin.historical_phases.edit', compact('historicalPhase', 'sites'));
    }

    public function update(UpdateHistoricalPhaseRequest $request, HistoricalPhase $historicalPhase)
    {
        $historicalPhase->update($request->validated());

        return redirect()->route('admin.historical-phases.index')->with('success', 'Fase storica aggiornata.');
    }

    public function destroy(HistoricalPhase $historicalPhase)
    {
        $historicalPhase->delete();

        return redirect()->route('admin.historical-phases.index')->with('success', 'Fase storica eliminata.');
    }
}
