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
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained();
            $table->foreignId('student_id')->constrained('users');
            $table->dateTime('enrolled_at');
            $table->dateTime('removed_at')->nullable();
            $table->timestamps();

            $table->unique(['course_class_id', 'student_id'], 'uq_enrollment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_student');
    }
};
