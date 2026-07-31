<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200)
            ->assertSee('Panel de administración');
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_public_can_submit_a_reservation(): void
    {
        $event = Event::create([
            'title' => 'Noche de museo',
            'description' => 'Visita guiada exclusiva',
            'location' => 'Urb. Huancaro F-7',
            'starts_at' => now()->addDay(),
            'capacity' => 20,
            'image_url' => 'https://images.unsplash.com/photo-1518998053901-5348d3961a04',
        ]);

        $response = $this->post('/reservas', [
            'event_id' => $event->id,
            'name' => 'Ana Torres',
            'email' => 'ana@example.com',
            'phone' => '946751365',
            'notes' => 'Quiero información adicional',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('reservations', [
            'email' => 'ana@example.com',
            'event_id' => $event->id,
        ]);
    }
}
