<?php

namespace App\Services;

use App\Models\Song;

class SongService
{
    public function getAll()
    {
        return Song::all();
    }

    public function getById($id)
    {
        return Song::find($id);
    }

    public function create(array $data)
    {
        return Song::create($data);
    }

    public function update($id, array $data)
    {
        $song = Song::find($id);
        if ($song) {
            $song->update($data);
            return $song;
        }
        return null;
    }

    public function delete($id)
    {
        $song = Song::find($id);
        if ($song) {
            return $song->delete();
        }
        return false;
    }
}
