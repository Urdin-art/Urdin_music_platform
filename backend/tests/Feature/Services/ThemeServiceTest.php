<?php

namespace Tests\Feature\Services;

use App\Models\Theme;
use App\Services\ThemeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $themeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->themeService = new ThemeService();
    }

    public function test_get_all_themes(): void
    {
        Theme::factory()->count(3)->create();
        $themes = $this->themeService->getAll();
        $this->assertCount(3, $themes);
    }

    public function test_get_theme_by_name(): void
    {
        $theme = Theme::factory()->create();
        $foundTheme = $this->themeService->getByName($theme->name);
        $this->assertEquals($theme->name, $foundTheme->name);
    }

    public function test_create_theme(): void
    {
        $data = Theme::factory()->make()->toArray();
        $theme = $this->themeService->create($data);
        $this->assertDatabaseHas('themes', ['id' => $theme->id]);
    }

    public function test_update_theme(): void
    {
        $theme = Theme::factory()->create();
        $newData = ['value' => 'new value'];
        $this->themeService->update($theme->id, $newData);
        $this->assertDatabaseHas('themes', ['id' => $theme->id, 'value' => 'new value']);
    }

    public function test_delete_theme(): void
    {
        $theme = Theme::factory()->create();
        $this->themeService->delete($theme->id);
        $this->assertDatabaseMissing('themes', ['id' => $theme->id]);
    }
}
