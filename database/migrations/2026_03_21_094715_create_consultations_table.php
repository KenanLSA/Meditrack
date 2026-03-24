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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('gravida_parity')->nullable();
            $table->string('lmp')->nullable();

            $table->string('surgical_history')->nullable();
            $table->string('allergy')->nullable();

            $table->string('menarche')->nullable();
            $table->enum('cycle', ['Regular', 'Irregular'])->default('Regular');
            $table->string('cycle_length')->nullable();
            $table->string('duration')->nullable();
            $table->string('flow')->nullable();
            $table->string('dysmenorrhea')->nullable();
            $table->string('menopause')->nullable();

            $table->string('contraception')->nullable();
            $table->string('pap_smear')->nullable();
            $table->string('fm_fibroid')->nullable();
            $table->string('fm_malignancy')->nullable();
            $table->string('fm_menopause')->nullable();

            $table->string('presenting_complaint')->nullable();

            $table->decimal('weight')->nullable();
            $table->decimal('height')->nullable();
            $table->decimal('bmi')->nullable();
            $table->decimal('blood_pressure')->nullable();
            $table->decimal('pulse')->nullable();
            $table->decimal('blood_glucose')->nullable();
            $table->string('dental_care')->nullable();
            $table->string('breast')->nullable();
            $table->string('thyroid_examination')->nullable();
            $table->string('cardiovascular_system')->nullable();
            $table->string('respiratory_system')->nullable();
            $table->string('cns')->nullable();

            $table->string('abdominal_examination')->nullable();
            $table->string('vaginal_examination')->nullable();

            $table->string('blood_group')->nullable();
            $table->string('hb')->nullable();
            $table->string('vdrl')->nullable();
            $table->string('hiv')->nullable();
            $table->string('hepatitis')->nullable();
            $table->string('others')->nullable();

            $table->string('ultrasound')->nullable();
            $table->string('diagnosis')->nullable();
            $table->string('treatment_plan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
