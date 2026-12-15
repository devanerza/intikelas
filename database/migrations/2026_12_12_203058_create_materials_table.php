<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('file_path', 255);
            $table->string('original_name', 255);
            $table->string('mime_type', 127);
            $table->unsignedInteger('file_size');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE materials ADD CONSTRAINT ck_material_size CHECK (file_size <= 5242880)');
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
