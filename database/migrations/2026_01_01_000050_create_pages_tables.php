<?php

/*
 * Migration: 2026_01_01_000050_create_pages_tables.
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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('meta_description', 300)->nullable();
            $table->longText('draft_blocks')->nullable();
            $table->longText('published_blocks')->nullable();
            $table->boolean('is_home')->default(false)->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
        Schema::create('page_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->longText('blocks');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_revisions');
        Schema::dropIfExists('pages');
    }
};
