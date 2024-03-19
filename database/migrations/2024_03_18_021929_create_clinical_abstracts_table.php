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
        Schema::create('clinical_abstracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('abstract_number');
            $table->date('date_of_admission');
            $table->date('date_of_discharge');
            $table->string('attending_physician');
            $table->string('chief_complaint');
            $table->text('admitting_diagnosis');
            $table->text('medical_history');
            $table->text('physical_findings');
            $table->text('laboratory_and_diagnostic_findings');
            $table->text('medications');
            $table->text('final_diagnosis');
            $table->text('final_disposition');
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
        Schema::dropIfExists('clinical_abstracts');
    }
};
