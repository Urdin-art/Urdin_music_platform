<?php

namespace Tests\Feature\Services;

use App\Models\BackendUser;
use App\Services\BackendUserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BackendUserServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $backendUserService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->backendUserService = new BackendUserService();
    }

    public function test_create_backend_user(): void
    {
        $data = [
            'username' => 'testuser',
            'password' => 'password',
        ];
        $user = $this->backendUserService->create($data);
        $this->assertDatabaseHas('backend_users', ['username' => 'testuser']);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_update_backend_user(): void
    {
        $user = BackendUser::factory()->create();
        $newData = ['username' => 'newuser'];
        $this->backendUserService->update($user->id, $newData);
        $this->assertDatabaseHas('backend_users', ['id' => $user->id, 'username' => 'newuser']);
    }

    public function test_update_backend_user_password(): void
    {
        $user = BackendUser::factory()->create();
        $newData = ['password' => 'newpassword'];
        $this->backendUserService->update($user->id, $newData);
        $this->assertTrue(Hash::check('newpassword', $user->fresh()->password));
    }

    public function test_delete_backend_user(): void
    {
        $user = BackendUser::factory()->create();
        $this->backendUserService->delete($user->id);
        $this->assertDatabaseMissing('backend_users', ['id' => $user->id]);
    }
}
