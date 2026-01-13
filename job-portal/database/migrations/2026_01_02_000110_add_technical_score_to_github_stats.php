<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('github_stats', function (Blueprint $table) {
            $table->float('technical_score')->default(0)->after('total_commits');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('github_stats', function (Blueprint $table) {
            $table->dropColumn('technical_score');
        });
    }
};
