<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * When a teacher first opened a lesson room. The room page shows the whole
 * Live Lessons guide underneath the lesson that first time and collapses it
 * to a one-paragraph summary afterwards, so the camera and phone setup is
 * unmissable once and never in the way again.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('live_lesson_guide_seen_at')->nullable()->after('trial_ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('live_lesson_guide_seen_at');
        });
    }
};
