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
        Schema::create('document_counts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->bigInteger('tabulated_record_count')->default(0);
            $table->bigInteger('visiting_record_count')->default(0);
            $table->bigInteger('laboratory_record_count')->default(0);
            $table->bigInteger('prescription_count')->default(0);
            $table->bigInteger('laboratory_request_count')->default(0);
            $table->bigInteger('medical_certificate_out_patient_count')->default(0);
            $table->bigInteger('medical_certificate_in_patient_count')->default(0);
            $table->bigInteger('referral_forms_count')->default(0);
            $table->bigInteger('admitting_orders_count')->default(0);
            $table->bigInteger('procedure_forms_count')->default(0);
            $table->bigInteger('operative_technique_count')->default(0);
            $table->bigInteger('medical_clearance_count')->default(0);
            $table->bigInteger('clinical_abstract_count')->default(0);
            $table->bigInteger('billing_count')->default(0);
            $table->bigInteger('appointment_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_counts');
    }
};
