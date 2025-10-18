<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class Blogs_Test extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_See_all_Blogs(): void
    {
        $response = $this->get('/api/blogs');

        $response->assertStatus(200);
    }

    public function test_Search_Blog(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/api/blogs?search=title');

        $response->assertStatus(200);
    }
}
