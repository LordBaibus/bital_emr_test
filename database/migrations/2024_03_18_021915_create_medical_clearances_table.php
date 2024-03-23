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
        Schema::create('medical_clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('clearance_number');
            $table->date('date_of_clearance');
            $table->text('symptoms');
            $table->text('salient_features');
            $table->text('diagnosis');
            $table->string('recommendation');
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
        Schema::dropIfExists('medical_clearances');
    }
};
