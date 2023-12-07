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
        Schema::create('control_parts', function (Blueprint $table) {
            $table->foreignid('control_id')->constrained()->cascadeOnDelete();
            $table->foreignid('part_id')->constrained();
            $table->primary(['control_id','part_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('control_parts');
    }
};
