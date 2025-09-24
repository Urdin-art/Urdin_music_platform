<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    protected $configurationService;

    public function __construct(ConfigurationService $configurationService)
    {
        $this->configurationService = $configurationService;
    }

    public function index()
    {
        return $this->configurationService->getAll();
    }

    public function store(Request $request)
    {
        return $this->configurationService->create($request->all());
    }

    public function show(string $id)
    {
        return $this->configurationService->getById($id);
    }

    public function update(Request $request, string $id)
    {
        return $this->configurationService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->configurationService->delete($id);
    }
}
