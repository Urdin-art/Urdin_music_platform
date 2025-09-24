<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StatisticService;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    protected $statisticService;

    public function __construct(StatisticService $statisticService)
    {
        $this->statisticService = $statisticService;
    }

    public function index()
    {
        return $this->statisticService->getAll();
    }

    public function store(Request $request)
    {
        return $this->statisticService->create($request->all());
    }

    public function export()
    {
        $statistics = $this->statisticService->getAll();
        return response()->json($statistics);
    }

    public function reset()
    {
        $this->statisticService->deleteAll();
        return redirect()->route('backend.dashboard');
    }
}
