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
        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('photo')->nullable();
            $table->string('position');
            $table->string('position_en')->nullable();
            $table->enum('committee_level', ['district', 'thana', 'ward_campus'])->default('district')->index();
            $table->string('unit_name')->nullable(); // e.g. "বেগমগঞ্জ থানা", "নোবিপ্রবি ক্যাম্পাস"
            $table->string('unit_name_en')->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('committee_members');
    }
};
