<?php

/*
 * Migration: 2026_01_01_000070_create_student_tables.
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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->string('academic_year', 20);
            $table->unsignedTinyInteger('semester');
            $table->decimal('practical_mark', 5, 2)->nullable();
            $table->decimal('theory_mark', 5, 2)->nullable();
            $table->unsignedTinyInteger('attendance_percent')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'course_id', 'academic_year', 'semester'], 'enrollment_unique');
        });
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('enrollments');
    }
};
