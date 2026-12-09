<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Palaka');
        $this->get('/services')->assertOk();
    }

    public function test_booking_page_renders_for_user(): void
    {
        $user = User::factory()->create(['name' => 'Budi']);

        $this->actingAs($user)->get('/booking')
            ->assertOk()
            ->assertSee('value="Budi"', false);
    }

    public function test_admin_dashboard_renders_without_mojibake(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $html = $this->actingAs($admin)->get('/admin')->assertOk()->getContent();

        $this->assertStringNotContainsString('Ã', $html);
        $this->assertStringNotContainsString('â€', $html);
    }

    public function test_user_dashboard_renders(): void
    {
        $this->actingAs(User::factory()->create())->get('/user')->assertOk();
    }
}
