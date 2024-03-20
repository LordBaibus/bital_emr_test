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
        Schema::create('operative_techniques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('document_number');
            $table->string('surgeon');
            $table->string('first_assistant_surgeon')->nullable();
            $table->string('second_assistant_surgeon')->nullable();
            $table->string('anesthesiologist')->nullable();
            $table->string('anesthesia')->nullable();
            $table->time('anesthesia_started')->nullable();
            $table->time('anesthesia_ended')->nullable();
            $table->string('scrub_nurse')->nullable();
            $table->string('circulating_nurse')->nullable();
            $table->time('operation_started')->nullable();
            $table->time('operation_ended')->nullable();
            $table->text('initial_operative_diagnosis')->nullable();
            $table->text('final_operative_diagnosis')->nullable();
            $table->text('operation_performed')->nullable();
            $table->string('specimen')->nullable();
            $table->string('histopath')->nullable();
            $table->text('operative_technique_and_findings')->nullable();
            $table->date('date_performed')->nullable();
            $table->string('option')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operative_techniques');
    }
};
