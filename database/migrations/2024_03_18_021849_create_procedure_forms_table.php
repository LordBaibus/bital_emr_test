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
        Schema::create('procedure_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('procedure_number');
            $table->string('type_of_procedure');
            $table->date('date');
            $table->string('attending_physician');
            $table->string('indication');
            $table->text('findings');
            $table->text('diagnosis');
            $table->text('medications');
            $table->binary('images');
            $table->string('name_of_doctor');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE procedure_forms MODIFY COLUMN images LONGBLOB');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procedure_forms');
    }
};
