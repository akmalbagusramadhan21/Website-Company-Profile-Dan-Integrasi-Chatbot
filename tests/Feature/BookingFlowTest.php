<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_print_booking_from_form_succeeds(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/booking', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Mawar 1',
            'service' => 'Print Hitam Putih 3 lembar',
            'print_type' => 'bw',
            'qty' => '3',
            'payment_method' => 'Cash',
            'notes' => '',
        ])->assertRedirect('/booking')->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', ['price' => 1500, 'user_id' => $user->id]);
    }

    public function test_service_booking_succeeds(): void
    {
        $this->actingAs(User::factory()->create())->post('/booking', [
            'name' => 'Ani',
            'email' => 'ani@example.com',
            'phone' => '0812',
            'address' => 'Jl. Melati',
            'service' => 'Service LCD',
            'payment_method' => 'QRIS',
        ])->assertRedirect('/booking')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', ['price' => 350000]);
    }

    public function test_booking_with_proof_image_succeeds(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $this->actingAs(User::factory()->create())->post('/booking', [
            'name' => 'Cici',
            'email' => 'cici@example.com',
            'phone' => '0813',
            'address' => 'Jl. Kenanga',
            'service' => 'Install Windows',
            'payment_method' => 'Cash',
            'payment_proof' => \Illuminate\Http\UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect('/booking')->assertSessionHasNoErrors();

        $this->assertDatabaseCount('bookings', 1);
    }
}
