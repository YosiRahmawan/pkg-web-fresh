<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAchievementsAndCertificationsToGurusTable extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            if (!Schema::hasColumn('gurus', 'achievements')) {
                $table->json('achievements')->nullable()->after('social_media_linkedin');
            }
            if (!Schema::hasColumn('gurus', 'certifications')) {
                $table->json('certifications')->nullable()->after('achievements');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            // Only drop the columns if the 'bio' column (created by 2026_06_06_000000) does not exist.
            // This prevents duplicate drop errors if the earlier migration is rolled back at the same time.
            if (!Schema::hasColumn('gurus', 'bio')) {
                $columns = [];
                if (Schema::hasColumn('gurus', 'achievements')) {
                    $columns[] = 'achievements';
                }
                if (Schema::hasColumn('gurus', 'certifications')) {
                    $columns[] = 'certifications';
                }
                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            }
        });
    }
}