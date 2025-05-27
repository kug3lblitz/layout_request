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
            $table->string('description')->nullable();
            $table->string('order_number')->nullable();
            $table->string('pool_shape')->nullable();
            $table->integer('width_feet')->nullable();
            $table->integer('width_inches')->nullable();
            $table->integer('length_feet')->nullable();
            $table->integer('length_inches')->nullable();
            $table->integer('shallow_depth_feet')->nullable();
            $table->integer('shallow_depth_inches')->nullable();
            $table->integer('deep_depth_feet')->nullable();
            $table->integer('deep_depth_inches')->nullable();
            $table->string('panel_line')->nullable();
            $table->string('dig_type')->nullable();
            $table->string('corners')->nullable();
            $table->string('corner_size')->nullable();
            $table->string('coping')->nullable();
            $table->string('deck_support')->nullable();
            $table->string('auto_cover')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layout_requests', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'order_number',
                'pool_shape',
                'width_feet',
                'width_inches',
                'length_feet',
                'length_inches',
                'shallow_depth_feet',
                'shallow_depth_inches',
                'deep_depth_feet',
                'deep_depth_inches',
                'panel_line',
                'dig_type',
                'corners',
                'corner_size',
                'coping',
                'deck_support',
                'auto_cover'
            ]);
        });
    }
};
