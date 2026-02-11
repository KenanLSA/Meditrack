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
        Schema::create('patients', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('reference')->unique();

            $table->string('last_name');
            $table->string('first_name');
            $table->string('nic')->nullable()->unique();
            $table->integer('age', unsigned: true)
                ->nullable()->range(1, 99);
            $table->enum('gender', ['male', 'female'])->default('female');
            $table->string('phone', 8);
            $table->string('email')->nullable()->unique();
            $table->string('address', 200)->nullable();
            $table->string('nationality')->default('Mauritius');
            $table->string('remarks', 1000)->nullable();

            // auditing
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
