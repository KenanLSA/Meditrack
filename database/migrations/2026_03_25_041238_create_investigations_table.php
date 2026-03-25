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
        Schema::create('investigations', function (Blueprint $table) {
            $table->id();

            $table->string('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('investigation_medical_test', function (Blueprint $table) {
            $table->id();

            $table->foreignId('investigation_id')->constrained('investigations');
            $table->foreignId('medical_test_id')->constrained('medical_tests');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investigations');
    }
};
