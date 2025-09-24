<?php

namespace App\Services;

use App\Models\Playlist;

class PlaylistService
{
    public function getAll()
    {
        return Playlist::with('songs')->get();
    }

    public function getById($id)
    {
        return Playlist::with('songs')->find($id);
    }

    public function create(array $data)
    {
        $playlist = Playlist::create($data);
        if (isset($data['songs'])) {
            foreach ($data['songs'] as $index => $songId) {
                $playlist->songs()->attach($songId, ['song_order' => $index]);
            }
        }
        return $playlist;
    }

    public function update($id, array $data)
    {
        $playlist = Playlist::find($id);
        if ($playlist) {
            $playlist->update($data);
            if (isset($data['songs'])) {
                $songs = [];
                foreach ($data['songs'] as $index => $songId) {
                    $songs[$songId] = ['song_order' => $index];
                }
                $playlist->songs()->sync($songs);
            }
            return $playlist;
        }
        return null;
    }

    public function delete($id)
    {
        $playlist = Playlist::find($id);
        if ($playlist) {
            $playlist->songs()->detach();
            return $playlist->delete();
        }
        return false;
    }
}
