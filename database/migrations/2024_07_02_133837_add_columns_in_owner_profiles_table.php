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
        Schema::table('owner_profiles', function (Blueprint $table) {
            $table->string('ptr_license')->after('philhealth_date_of_validity');
            $table->date('ptr_date_of_issuance')->after('ptr_license')->nullable();
            $table->date('ptr_date_of_validity')->after('ptr_date_of_issuance')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owner_profiles', function (Blueprint $table) {
            //
        });
    }
};
