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
        Schema::create('contact_supports', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->index()->unique();
            $table->foreignId('tenant_id');
            $table->foreignId('user_id')->nullable();
            $table->string('title');
            $table->string('type')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('pending')->comment('pending, checked, rejected');
            $table->json('attachment')->nullable();
            $table->json('meta')->nullable();
            $table->json('config')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_supports');
    }
};
