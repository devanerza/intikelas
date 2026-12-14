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
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->char('academic_year', 9);
            $table->enum('term', ['ganjil', 'genap']);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['academic_year', 'term'], 'uq_period');
            $table->index('is_active');
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE academic_periods ADD COLUMN active_marker TINYINT GENERATED ALWAYS AS (CASE WHEN is_active = 1 THEN 1 ELSE NULL END) VIRTUAL');
            DB::statement('CREATE UNIQUE INDEX uq_one_active_period ON academic_periods (active_marker)');
        } else {
            DB::statement('ALTER TABLE academic_periods ADD COLUMN active_marker TINYINT GENERATED ALWAYS AS (IF(is_active, 1, NULL)) VIRTUAL');
            DB::statement('ALTER TABLE academic_periods ADD UNIQUE KEY uq_one_active_period (active_marker)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_periods');
    }
};
