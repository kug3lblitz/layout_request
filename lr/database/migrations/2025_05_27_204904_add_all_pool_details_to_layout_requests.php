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
            // Add fields only if they don't exist yet
            if (!Schema::hasColumn('layout_requests', 'description')) {
                $table->text('description')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'order_number')) {
                $table->string('order_number')->nullable()->after('order');
            }
            
            if (!Schema::hasColumn('layout_requests', 'pool_shape')) {
                $table->string('pool_shape')->nullable();
            }
            
            // Dimensions
            if (!Schema::hasColumn('layout_requests', 'width_feet')) {
                $table->integer('width_feet')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'width_inches')) {
                $table->integer('width_inches')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'length_feet')) {
                $table->integer('length_feet')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'length_inches')) {
                $table->integer('length_inches')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'shallow_depth_feet')) {
                $table->integer('shallow_depth_feet')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'shallow_depth_inches')) {
                $table->integer('shallow_depth_inches')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'deep_depth_feet')) {
                $table->integer('deep_depth_feet')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'deep_depth_inches')) {
                $table->integer('deep_depth_inches')->nullable();
            }
            
            // Pool details
            if (!Schema::hasColumn('layout_requests', 'panel_line')) {
                $table->string('panel_line')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'dig_type')) {
                $table->string('dig_type')->nullable();
            }
            
            // Corner details
            if (!Schema::hasColumn('layout_requests', 'corners')) {
                $table->string('corners')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'corner_size')) {
                $table->string('corner_size')->nullable();
            }
            
            // Additional options
            if (!Schema::hasColumn('layout_requests', 'coping')) {
                $table->string('coping')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'deck_support')) {
                $table->string('deck_support')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'deck_support_quantity')) {
                $table->integer('deck_support_quantity')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'auto_cover')) {
                $table->string('auto_cover')->nullable();
            }
            
            if (!Schema::hasColumn('layout_requests', 'steps')) {
                $table->json('steps')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layout_requests', function (Blueprint $table) {
            // Only drop columns that exist
            $columns = [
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
                'deck_support_quantity',
                'auto_cover',
                'steps'
            ];
            
            // Simply attempt to drop each column one by one
            foreach ($columns as $column) {
                if (Schema::hasColumn('layout_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
