<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->json('stamp_information');
            $table->binary('logo1_image');
            $table->binary('logo2_image');
            $table->json('header_report');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE settings MODIFY COLUMN logo1_image MEDIUMBLOB');
        DB::statement('ALTER TABLE settings MODIFY COLUMN logo2_image MEDIUMBLOB');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
