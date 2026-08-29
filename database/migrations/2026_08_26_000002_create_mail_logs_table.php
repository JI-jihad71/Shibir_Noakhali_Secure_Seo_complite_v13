<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('to_address');
            $table->string('subject');
            $table->string('type', 40)->index(); // 'password-reset', 'contact-reply', 'membership-confirmation', 'membership-reply', 'custom', 'test'
            $table->enum('status', ['queued', 'sent', 'failed'])->default('queued')->index();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_logs');
    }
};
