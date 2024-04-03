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
        Schema::create('admitting_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('order_number');
            $table->date('date_creaated');
            $table->json('hematology');
            $table->json('chemistry');
            $table->json('imaging_studies');
            $table->json('renal_function_test');
            $table->json('urine_exam');
            $table->json('therapeutic');
            $table->json('iv_fluid');
            $table->json('oral_medications');
            $table->json('doctor_referral');
            $table->json('emergency_dialysis');
            $table->json('anticoagulant');
            $table->json('lowflux_dialyzer');
            $table->json('hiflux_dialyzer');
            $table->json('comanagement');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admitting_orders');
    }
};
