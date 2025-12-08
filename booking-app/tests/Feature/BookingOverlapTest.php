<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class BookingOverlapTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function cannot_create_overlapping_custom_booking()
    {
        // existing booking 10:00 - 11:00
        Booking::factory()->create([
            'booking_date' => '2021-12-20',
            'start_datetime' => '2021-12-20 10:00:00',
            'end_datetime' => '2021-12-20 11:00:00',
            'booking_type' => 'custom',
        ]);

        $response = $this->post('/booking', [
            'customer_name' => 'Test User',
            'customer_email' => 'a@b.com',
            'booking_date' => '2021-12-20',
            'booking_type' => 'custom',
            'start_time' => '10:30',
            'end_time' => '11:30',
        ]);

        $response->assertSessionHasErrors('overlap');
    }
}
