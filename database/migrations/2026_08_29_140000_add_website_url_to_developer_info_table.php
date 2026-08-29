<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('developer_info', function (Blueprint $table) {
            if (!Schema::hasColumn('developer_info', 'website_url')) {
                $table->string('website_url')->nullable()->after('skills');
            }
        });
    }

    public function down(): void
    {
        Schema::table('developer_info', function (Blueprint $table) {
            if (Schema::hasColumn('developer_info', 'website_url')) {
                $table->dropColumn('website_url');
            }
        });
    }
};
