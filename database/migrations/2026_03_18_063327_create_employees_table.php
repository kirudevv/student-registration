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
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id', 11)->primary();
            $table->string('first_name', 20);
            $table->string('last_name', 25);
            $table->email('email', 100);
            $table->string('phone_number', 20);
            $table->date('hire_date', 20);
            $table->id('job_id')->constrained('jobs');
            $table->decimal('salary', 8,2);
            $table->id('manager_id', 11)->constrained('employees');
            $table->foreignId('department_id', 11)->constrained('departments');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
