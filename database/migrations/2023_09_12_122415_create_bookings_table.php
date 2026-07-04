<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->date('beginDate');
            $table->date('endingDate');
            // User
            $table->foreignid('user_id')->nullable()->constrained();
            // Car
            $table->foreignid('car_id')->constrained();
            // Status
            $table->foreignid("status_id")->references('id')->on('status');
            // Path
            $table->foreignid('path_id')->constrained();
            // Agency
            $table->foreignid('beginAgency_id')->references('id')->on('agencies');
            $table->foreignid('endAgency_id')->nullable()->references('id')->on('agencies');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
