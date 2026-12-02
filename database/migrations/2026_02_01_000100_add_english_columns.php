<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * English twins of the public content. Each "*_en" column is optional: when it is empty the
 * Arabic text is shown instead (see App\Models\Concerns\Translatable).
 *
 * @author abdullah
 */
return new class extends Migration
{
    private const COLUMNS = [
        'programs' => ['name_en' => 'string', 'summary_en' => 'text', 'body_en' => 'longText'],
        'faculty_members' => ['name_en' => 'string', 'qualification_en' => 'string'],
        'posts' => ['title_en' => 'string', 'category_en' => 'string', 'excerpt_en' => 'text', 'body_en' => 'longText'],
        'menu_items' => ['label_en' => 'string'],
        'pages' => ['title_en' => 'string', 'meta_description_en' => 'string'],
        'courses' => ['name_en' => 'string'],
        'documents' => ['title_en' => 'string'],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                foreach ($columns as $name => $type) {
                    $table->{$type}($name)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, fn (Blueprint $table) => $table->dropColumn(array_keys($columns)));
        }
    }
};
