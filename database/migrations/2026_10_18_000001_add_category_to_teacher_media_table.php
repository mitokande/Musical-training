<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Splits the private document archive into sheet music ("notes") and lesson
 * material, so the Documents & Notes page can filter one from the other.
 *
 * Nullable on purpose: everything uploaded before this migration keeps an
 * unset category and still lists under "All", so no backfill is needed and
 * the My Content documents tab, the assignment media picker and the student
 * share flow all keep working untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_media', function (Blueprint $table) {
            $table->string('category', 20)->nullable()->after('kind');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_media', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
