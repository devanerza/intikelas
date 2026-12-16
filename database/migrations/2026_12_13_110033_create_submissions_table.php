<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained();
            $table->foreignId('student_id')->constrained('users');
            $table->string('file_path', 255)->nullable();
            $table->string('original_name', 255)->nullable();
            $table->string('mime_type', 127)->nullable();
            $table->unsignedInteger('file_size')->nullable();
            $table->dateTime('submitted_at');
            $table->decimal('score', 5, 2)->nullable();
            $table->dateTime('graded_at')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'student_id'], 'uq_submission');
        });

        DB::statement('ALTER TABLE submissions ADD CONSTRAINT ck_submission_score CHECK (score BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE submissions ADD CONSTRAINT ck_submission_size CHECK (file_size <= 5242880)');
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
