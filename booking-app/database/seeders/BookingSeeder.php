<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder {
    public function run() {
        // example: create 10000 bookings across last 30 days
        $faker = \Faker\Factory::create();
        for($i=0;$i<10000;$i++){
            $date = Carbon::today()->subDays(rand(0,29))->format('Y-m-d');
            $start = Carbon::parse($date.' '.sprintf('%02d:00', rand(8,17)));
            $end = (clone $start)->addMinutes(30 * (rand(1,3)));
            Booking::create([
                'customer_name'=>$faker->name,
                'customer_email'=>$faker->safeEmail,
                'booking_date'=>$date,
                'booking_type'=>'custom',
                'start_time'=>$start->format('H:i:s'),
                'end_time'=>$end->format('H:i:s'),
                'start_datetime'=>$start->toDateTimeString(),
                'end_datetime'=>$end->toDateTimeString(),
            ]);
        }
    }
}
