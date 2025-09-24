<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PlaylistService;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    protected $playlistService;

    public function __construct(PlaylistService $playlistService)
    {
        $this->playlistService = $playlistService;
    }

    public function index()
    {
        return $this->playlistService->getAll();
    }

    public function store(Request $request)
    {
        return $this->playlistService->create($request->all());
    }

    public function show(string $id)
    {
        return $this->playlistService->getById($id);
    }

    public function update(Request $request, string $id)
    {
        return $this->playlistService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->playlistService->delete($id);
    }
}
