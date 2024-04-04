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
        Schema::create('medical_certificate_out_patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('certificate_number');
            $table->string('date_of_consult');
            $table->text('diagnosis');
            $table->text('operation');
            $table->text('remarks')->nullable();
            $table->text('disclaimer')->nullable();
            $table->string('physician');
            $table->string('license_number');
            $table->string('ptr');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_certificate_out_patients');
    }
};
