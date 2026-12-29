<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_projects_page_loads_successfully(): void
    {
        $user = \App\Models\User::factory()->create([
            'role' => 'user'
        ]);

        $response = $this->actingAs($user)->get('/projects');

        $response->assertStatus(200);
    }

    public function test_projects_creation_requires_name(): void
    {
        $user = \App\Models\User::factory()->create([
            'role' => 'user'
        ]);

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => '',
            'status' => 'pending'
        ]);

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('projects', [
            'name' => ''
        ]);
    }

    public function test_guest_cannot_access_projects_page(): void
    {
        $response = $this->get('/projects');

        $response->assertRedirect(route('login'));
    }
}
