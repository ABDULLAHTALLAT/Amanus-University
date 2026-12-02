<?php

/*
 * Migration: 2026_01_01_000030_create_faculty_tables.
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
        Schema::create('faculty_members', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('qualification', 500)->nullable();
            $table->string('photo', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('faculty_member_program', function (Blueprint $table) {
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->primary(['faculty_member_id', 'program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty_member_program');
        Schema::dropIfExists('faculty_members');
    }
};
