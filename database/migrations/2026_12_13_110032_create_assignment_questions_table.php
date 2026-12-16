<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->text('question');
            $table->unique(['assignment_id', 'position'], 'uq_question_position');
        });

        DB::statement('ALTER TABLE assignment_questions ADD CONSTRAINT ck_question_position CHECK (position BETWEEN 1 AND 10)');
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_questions');
    }
};
