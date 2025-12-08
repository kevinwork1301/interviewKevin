<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // creator
            $table->string('customer_name');
            $table->string('customer_email');
            $table->date('booking_date')->index();
            $table->enum('booking_type', ['full', 'half', 'custom']);
            $table->enum('booking_slot', ['first_half','second_half'])->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            // materialized datetimes for quick overlap queries
            $table->dateTime('start_datetime')->index();
            $table->dateTime('end_datetime')->index();
            $table->timestamps();

            // composite index to fast filter by date range
            $table->index(['booking_date','start_datetime','end_datetime'], 'booking_date_range_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}
