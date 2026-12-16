<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('instructions')->nullable();
            $table->enum('type', ['essay', 'file']);
            $table->dateTime('due_at');
            $table->dateTime('grades_published_at')->nullable();
            $table->timestamps();

            $table->index(['course_class_id', 'due_at'], 'idx_assignment_due');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
