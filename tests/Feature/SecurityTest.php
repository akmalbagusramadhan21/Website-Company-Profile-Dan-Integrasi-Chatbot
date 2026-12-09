<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_download_invoice(): void
    {
        $booking = Booking::create([
            'name' => 'A', 'email' => 'a@b.c', 'phone' => '1', 'address' => 'x',
            'service' => 'Print', 'price' => 500, 'payment_method' => 'Cash',
        ]);

        $this->get("/invoice/{$booking->id}")->assertRedirect('/login');
    }

    public function test_user_cannot_download_other_users_invoice(): void
    {
        $booking = Booking::create([
            'user_id' => User::factory()->create()->id,
            'name' => 'A', 'email' => 'a@b.c', 'phone' => '1', 'address' => 'x',
            'service' => 'Print', 'price' => 500, 'payment_method' => 'Cash',
        ]);

        $this->actingAs(User::factory()->create())
            ->get("/invoice/{$booking->id}")
            ->assertForbidden();
    }

    public function test_non_admin_cannot_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_price_is_computed_server_side(): void
    {
        $this->actingAs(User::factory()->create())->post('/booking', [
            'name' => 'A', 'email' => 'a@b.c', 'phone' => '0812', 'address' => 'x',
            'service' => 'Print', 'print_type' => 'bw', 'qty' => 4,
            'payment_method' => 'Cash', 'price' => 1,
        ])->assertRedirect('/booking');

        $this->assertDatabaseHas('bookings', ['price' => 2000]);
    }
}
