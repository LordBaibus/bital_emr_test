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
        Schema::create('owner_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('sex');
            $table->string('nationality')->nullable();
            $table->string('title')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('email')->nullable();
            $table->string('specialty');
            $table->string('specialty_residency')->nullable();
            $table->string('specialty_year_completed')->nullable();
            $table->string('specialty_fellowship');
            $table->string('specialty_fellowship_residency')->nullable();
            $table->string('specialty_fellowship_year_completed')->nullable();
            $table->json('clinic');
            $table->json('schedule');
            $table->json('room_number');
            $table->json('logo');
            $table->json('in_patient_clinic');
            $table->string('medical_school')->nullable();
            $table->string('board_certification')->nullable();
            $table->string('others')->nullable();
            $table->string('medical_organization')->nullable();
            $table->string('prc_license');
            $table->date('prc_date_of_issuance');
            $table->date('prc_date_of_validity');
            $table->string('philhealth_accreditation_number');
            $table->date('philhealth_date_of_issuance');
            $table->date('philhealth_date_of_validity');
            $table->string('s2_license')->nullable();
            $table->date('s2_date_of_issuance')->nullable();
            $table->date('s2_date_of_validity')->nullable();
            $table->string('hmo_accreditation')->nullable();
            $table->json('list_of_hmo_accreditation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owner_profiles');
    }
};
