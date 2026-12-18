<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->dateTime('opened_at');
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE attendance_sessions ADD COLUMN open_class_id BIGINT GENERATED ALWAYS AS (CASE WHEN closed_at IS NULL THEN course_class_id ELSE NULL END) VIRTUAL');
            DB::statement('CREATE UNIQUE INDEX uq_one_open_session ON attendance_sessions (open_class_id)');
        } else {
            DB::statement('ALTER TABLE attendance_sessions ADD COLUMN open_class_id BIGINT UNSIGNED GENERATED ALWAYS AS (IF(closed_at IS NULL, course_class_id, NULL)) VIRTUAL');
            DB::statement('ALTER TABLE attendance_sessions ADD UNIQUE KEY uq_one_open_session (open_class_id)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
