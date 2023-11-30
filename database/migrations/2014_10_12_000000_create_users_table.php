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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('businessName')->nullable();
            // héritage
            $table->foreignid('typeUsers_id')->nullable()->constrained();
            //$table->foreign("typeUsers_id")->references('id')->on('typeUsers');
            // if User is Driver
            $table->string('street')->nullable();
            $table->string('postalCode')->nullable();
            $table->string('city')->nullable();
            $table->string('phoneNumber')->nullable();
            $table->string('licenceNumber')->nullable();
            // Information
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
