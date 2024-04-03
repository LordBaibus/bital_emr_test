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
        Schema::create('referral_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('referral_number');
            $table->date('date_of_referral');
            $table->string('name_of_doctor');
            $table->string('specialty_of_doctor');
            $table->text('symptoms');
            $table->text('impression');
            $table->text('remarks');
            $table->string('physician');
            $table->string('license');
            $table->string('ptr');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_forms');
    }
};
