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
        Schema::table('branches', function (Blueprint $table) {
            $table->index(['is_active', 'display_order']);
        });

        Schema::table('committee_members', function (Blueprint $table) {
            $table->index(['is_visible', 'committee_level', 'display_order']);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->index(['is_active', 'display_order']);
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->index(['is_active', 'is_important']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'display_order']);
        });

        Schema::table('committee_members', function (Blueprint $table) {
            $table->dropIndex(['is_visible', 'committee_level', 'display_order']);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'display_order']);
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'is_important']);
        });
    }
};
