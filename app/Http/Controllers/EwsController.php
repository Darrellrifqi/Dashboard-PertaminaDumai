<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Services\KpiCalculatorService;
use Illuminate\View\View;

class EwsController extends Controller
{
    public function __construct(private readonly KpiCalculatorService $kpiService)
    {
    }

    public function index(): View
    {
        $summary = $this->kpiService->getSummary();
        $assetBreakdowns = $summary['asset_breakdown'];

        return view('ews.index', compact('assetBreakdowns'));
    }

    public function show(Asset $asset): View
    {
        $summary = $this->kpiService->getSummary();
        $assetData = collect($summary['asset_breakdown'])->firstWhere('id', $asset->id);

        return view('ews.show', compact('asset', 'assetData'));
    }
}
