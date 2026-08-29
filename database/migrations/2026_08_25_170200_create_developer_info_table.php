<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('developer_info', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('education')->nullable();
            $table->string('position')->nullable();          // Org position e.g. কর্মী
            $table->string('photo_path')->nullable();        // Path to version-controlled image
            $table->text('bio')->nullable();                 // Short intro / description
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('skills')->nullable();              // Array of skill strings
            $table->string('github_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('developer_info');
    }
};
