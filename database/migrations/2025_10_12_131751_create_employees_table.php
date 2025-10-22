<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Find this function in your create_employees_table migration file
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique()->nullable();
            $table->string('first_name');      // This was likely misspelled before
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('position');
            $table->string('department');
            $table->string('contact_number')->nullable();
            $table->string('address')->nullable();
            $table->string('face_picture')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};