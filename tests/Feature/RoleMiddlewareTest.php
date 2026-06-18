<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_view_only_cannot_access_units(): void
    {
        $role = Role::create(['name'=>'View Only','slug'=>'view_only']);
        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        $this->actingAs($user)
            ->get('/units')
            ->assertStatus(403);
    }
}
