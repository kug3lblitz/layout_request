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
        Schema::table('layout_requests', function (Blueprint $table) {
            $table->json('notification_emails')->nullable()->after('closed_on');
            $table->string('completed_drawing')->nullable()->after('notification_emails');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layout_requests', function (Blueprint $table) {
            $table->dropColumn(['notification_emails', 'completed_drawing']);
        });
    }
};
