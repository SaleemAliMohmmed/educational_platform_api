<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return array_merge([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'Secret123',
            'phone' => '500000001',
        ], $extra);
    }

    public function test_registration_cannot_grant_admin_rights(): void
    {
        $this->postJson('/api/register', $this->payload(['admin' => '1']))
            ->assertStatus(201);

        $user = User::where('email', 'student@example.com')->firstOrFail();

        $this->assertFalse($user->isAdmin());
        $this->assertSame('500000001', (string) $user->phone);
    }

    public function test_regular_user_is_forbidden_from_admin_routes(): void
    {
        $user = User::create($this->payload(['password' => bcrypt('Secret123')]));
        Sanctum::actingAs($user);

        $this->postJson('/api/countries', ['name' => 'Testland'])->assertForbidden();
    }

    public function test_guest_is_rejected_from_admin_routes(): void
    {
        $this->postJson('/api/countries', ['name' => 'Testland'])->assertUnauthorized();
    }

    public function test_admin_passes_the_admin_middleware(): void
    {
        $admin = User::create($this->payload(['password' => bcrypt('Secret123')]));
        $admin->forceFill(['admin' => '1'])->save();
        Sanctum::actingAs($admin);

        $status = $this->postJson('/api/countries', [])->status();

        $this->assertNotContains($status, [401, 403]);
    }

    public function test_make_admin_command_promotes_user(): void
    {
        User::create($this->payload(['password' => bcrypt('Secret123')]));

        $this->artisan('user:make-admin', ['email' => 'student@example.com'])->assertSuccessful();

        $this->assertTrue(User::where('email', 'student@example.com')->first()->isAdmin());
    }
}
