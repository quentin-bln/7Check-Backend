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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->date('beginDate');
            $table->date('endingDate');
            $table->foreignId('variant_id')->constrained('variants');
            $table->foreignId('beginAgency_id')->constrained('agencies');
            $table->foreignId('endingAgency_id')->constrained('agencies');
            $table->integer('passenger_count')->default(0);
            $table->boolean('isDone')->default(false);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
