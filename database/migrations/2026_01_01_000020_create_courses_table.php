<?php

/*
 * Migration: 2026_01_01_000020_create_courses_table.
 *
 * @author abdullah
 */
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 30)->nullable();
            $table->unsignedTinyInteger('study_year');
            $table->unsignedTinyInteger('semester');
            $table->unsignedTinyInteger('credit_hours')->default(3);
            $table->boolean('has_practical')->default(true);
            $table->timestamps();
            $table->unique(['program_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
