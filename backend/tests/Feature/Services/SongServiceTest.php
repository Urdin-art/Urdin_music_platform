<?php

namespace Tests\Feature\Services;

use App\Models\Song;
use App\Services\SongService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $songService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->songService = new SongService();
    }

    public function test_get_all_songs(): void
    {
        Song::factory()->count(3)->create();
        $songs = $this->songService->getAll();
        $this->assertCount(3, $songs);
    }

    public function test_get_song_by_id(): void
    {
        $song = Song::factory()->create();
        $foundSong = $this->songService->getById($song->id);
        $this->assertEquals($song->id, $foundSong->id);
    }

    public function test_create_song(): void
    {
        $data = Song::factory()->make()->toArray();
        $song = $this->songService->create($data);
        $this->assertDatabaseHas('songs', ['id' => $song->id]);
    }

    public function test_update_song(): void
    {
        $song = Song::factory()->create();
        $newData = ['title' => 'New Title'];
        $this->songService->update($song->id, $newData);
        $this->assertDatabaseHas('songs', ['id' => $song->id, 'title' => 'New Title']);
    }

    public function test_delete_song(): void
    {
        $song = Song::factory()->create();
        $this->songService->delete($song->id);
        $this->assertDatabaseMissing('songs', ['id' => $song->id]);
    }
}
