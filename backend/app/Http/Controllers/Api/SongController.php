<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SongService;
use Illuminate\Http\Request;

class SongController extends Controller
{
    protected $songService;

    public function __construct(SongService $songService)
    {
        $this->songService = $songService;
    }

    public function index()
    {
        return $this->songService->getAll();
    }

    public function store(Request $request)
    {
        return $this->songService->create($request->all());
    }

    public function show(string $id)
    {
        return $this->songService->getById($id);
    }

    public function update(Request $request, string $id)
    {
        return $this->songService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->songService->delete($id);
    }
}
