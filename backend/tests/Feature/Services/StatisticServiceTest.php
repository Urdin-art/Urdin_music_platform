<?php

namespace Tests\Feature\Services;

use App\Models\Statistic;
use App\Services\StatisticService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $statisticService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->statisticService = new StatisticService();
    }

    public function test_get_all_statistics(): void
    {
        Statistic::factory()->count(3)->create();
        $statistics = $this->statisticService->getAll();
        $this->assertCount(3, $statistics);
    }

    public function test_create_statistic(): void
    {
        $data = Statistic::factory()->make()->toArray();
        $statistic = $this->statisticService->create($data);
        $this->assertDatabaseHas('statistics', ['id' => $statistic->id]);
    }

    public function test_delete_all_statistics(): void
    {
        Statistic::factory()->count(5)->create();
        $this->statisticService->deleteAll();
        $this->assertDatabaseCount('statistics', 0);
    }
}
