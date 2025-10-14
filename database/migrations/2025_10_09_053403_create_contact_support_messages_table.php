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
        Schema::create('contact_support_messages', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->index()->unique();
            $table->foreignId('contact_support_id');
            $table->string('sender_type');
            $table->unsignedInteger('sender_id');
            $table->string('send_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->text('message')->nullable();
            $table->json('attachment')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_support_messages');
    }
};
