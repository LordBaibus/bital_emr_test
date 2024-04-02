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
        Schema::create('medical_certificate_in_patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('certificate_number');
            $table->date('date_of_admission');
            $table->date('date_of_discharge');
            $table->text('diagnosis');
            $table->text('operation');
            $table->text('remarks');
            $table->text('disclaimer');
            $table->string('attending_physician');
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
        Schema::dropIfExists('medical_certificate_in_patients');
    }
};
