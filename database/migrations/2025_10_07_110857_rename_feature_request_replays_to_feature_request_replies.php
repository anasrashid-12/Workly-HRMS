<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::rename('feature_request_replays', 'feature_request_replies');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('feature_request_replays', 'feature_request_replies');
    }
};
