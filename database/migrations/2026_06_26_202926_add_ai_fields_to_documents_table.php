<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            $table->enum('status', [
                'processing',
                'completed',
                'failed'
            ])->default('processing');

            $table->longText('content')->nullable();

            $table->longText('summary')->nullable();

            $table->enum('ai_status', [
                'pending',
                'completed'
            ])->default('pending');

        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            $table->dropColumn([
                'status',
                'content',
                'summary',
                'ai_status'
            ]);

        });
    }
};