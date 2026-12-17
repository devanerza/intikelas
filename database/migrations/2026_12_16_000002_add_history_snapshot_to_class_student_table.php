<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_student', function (Blueprint $table) {
            $table->unsignedTinyInteger('semester')->nullable()->after('student_id');
            $table->unsignedBigInteger('course_id')->nullable()->after('semester');
            $table->unsignedBigInteger('academic_period_id')->nullable()->after('course_id');
            $table->unsignedBigInteger('lecturer_id')->nullable()->after('academic_period_id');
        });

        DB::table('class_student')->update([
            'semester' => DB::raw('(SELECT semester FROM users WHERE users.id = class_student.student_id)'),
            'course_id' => DB::raw('(SELECT course_id FROM course_classes WHERE course_classes.id = class_student.course_class_id)'),
            'academic_period_id' => DB::raw('(SELECT academic_period_id FROM course_classes WHERE course_classes.id = class_student.course_class_id)'),
            'lecturer_id' => DB::raw('(SELECT lecturer_id FROM course_classes WHERE course_classes.id = class_student.course_class_id)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('class_student', function (Blueprint $table) {
            $table->dropColumn(['semester', 'course_id', 'academic_period_id', 'lecturer_id']);
        });
    }
};
