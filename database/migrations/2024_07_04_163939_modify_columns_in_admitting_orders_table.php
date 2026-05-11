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
        Schema::table('admitting_orders', function (Blueprint $table) {
            $table->dropTimestamps();
            $table->dropColumn([
                'hematology',
                'chemistry', 
                'imaging_studies', 
                'renal_function_test',
                'urine_exam',
                'therapeutic',
                'iv_fluid',
                'oral_medications',
                'doctor_referral',
                'emergency_dialysis',
                'anticoagulant',
                'lowflux_dialyzer',
                'hiflux_dialyzer',
                'comanagement'
            ]);
        });

        Schema::table('admitting_orders', function (Blueprint $table) {
            $table->string('admission');
            $table->json('diet');
            $table->json('monitor');
            $table->json('iv_fluid');
            $table->json('hematology');
            $table->json('chemistry');
            $table->json('imaging_studies');
            $table->json('microscopy');
            $table->json('others');
            $table->json('medications');
            $table->json('oxygenation');
            $table->json('procedures');
            $table->json('referral_for_consult');
            $table->json('referral_for_comanagement');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admitting_orders', function (Blueprint $table) {
            //
        });
    }
};
