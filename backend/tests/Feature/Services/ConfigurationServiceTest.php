<?php

namespace Tests\Feature\Services;

use App\Models\Configuration;
use App\Services\ConfigurationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfigurationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $configurationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->configurationService = new ConfigurationService();
    }

    public function test_get_all_configurations(): void
    {
        Configuration::factory()->count(3)->create();
        $configurations = $this->configurationService->getAll();
        $this->assertCount(3, $configurations);
    }

    public function test_get_configuration_by_name(): void
    {
        $configuration = Configuration::factory()->create();
        $foundConfiguration = $this->configurationService->getByName($configuration->name);
        $this->assertEquals($configuration->name, $foundConfiguration->name);
    }

    public function test_create_configuration(): void
    {
        $data = Configuration::factory()->make()->toArray();
        $configuration = $this->configurationService->create($data);
        $this->assertDatabaseHas('configurations', ['id' => $configuration->id]);
    }

    public function test_update_configuration(): void
    {
        $configuration = Configuration::factory()->create();
        $newData = ['value' => 'new value'];
        $this->configurationService->update($configuration->id, $newData);
        $this->assertDatabaseHas('configurations', ['id' => $configuration->id, 'value' => 'new value']);
    }

    public function test_delete_configuration(): void
    {
        $configuration = Configuration::factory()->create();
        $this->configurationService->delete($configuration->id);
        $this->assertDatabaseMissing('configurations', ['id' => $configuration->id]);
    }
}
