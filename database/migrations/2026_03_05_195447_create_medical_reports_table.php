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
        Schema::create('medical_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')->constrained('appointments');

            $table->string('consultation_for');
            $table->string('medical_history');
            $table->string('examination');
            $table->string('investigations');
            $table->string('ultrasound');
            $table->string('diagnosis');
            $table->string('prescription');
            $table->string('plan');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_reports');
    }
};
