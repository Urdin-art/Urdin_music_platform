<?php

namespace Tests\Feature\Services;

use App\Models\Playlist;
use App\Models\Song;
use App\Services\PlaylistService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaylistServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $playlistService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->playlistService = new PlaylistService();
    }

    public function test_get_all_playlists(): void
    {
        Playlist::factory()->count(3)->create();
        $playlists = $this->playlistService->getAll();
        $this->assertCount(3, $playlists);
    }

    public function test_get_playlist_by_id(): void
    {
        $playlist = Playlist::factory()->create();
        $foundPlaylist = $this->playlistService->getById($playlist->id);
        $this->assertEquals($playlist->id, $foundPlaylist->id);
    }

    public function test_create_playlist(): void
    {
        $songs = Song::factory()->count(3)->create();
        $data = [
            'name' => 'My Playlist',
            'songs' => $songs->pluck('id')->toArray(),
        ];
        $playlist = $this->playlistService->create($data);
        $this->assertDatabaseHas('playlists', ['id' => $playlist->id]);
        $this->assertCount(3, $playlist->songs);
    }

    public function test_update_playlist(): void
    {
        $playlist = Playlist::factory()->create();
        $songs = Song::factory()->count(2)->create();
        $newData = [
            'name' => 'New Name',
            'songs' => $songs->pluck('id')->toArray(),
        ];
        $this->playlistService->update($playlist->id, $newData);
        $this->assertDatabaseHas('playlists', ['id' => $playlist->id, 'name' => 'New Name']);
        $this->assertCount(2, $playlist->fresh()->songs);
    }

    public function test_delete_playlist(): void
    {
        $playlist = Playlist::factory()->create();
        $this->playlistService->delete($playlist->id);
        $this->assertDatabaseMissing('playlists', ['id' => $playlist->id]);
    }
}
