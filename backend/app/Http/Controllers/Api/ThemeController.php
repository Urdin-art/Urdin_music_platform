<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ThemeService;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    protected $themeService;

    public function __construct(ThemeService $themeService)
    {
        $this->themeService = $themeService;
    }

    public function index()
    {
        return $this->themeService->getAll();
    }

    public function store(Request $request)
    {
        return $this->themeService->create($request->all());
    }

    public function show(string $id)
    {
        return $this->themeService->getById($id);
    }

    public function update(Request $request, string $id)
    {
        return $this->themeService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->themeService->delete($id);
    }
}
