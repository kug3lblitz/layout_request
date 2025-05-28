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
         Schema::create('layout_requests', function (Blueprint $table) {
             $table->id();
             $table->string('status')->default('open');
             $table->boolean('is_draft')->default(false);
             $table->string('type');
             $table->boolean('express')->default(false);
             $table->string('priority')->default('normal');
             $table->string('dealer')->nullable();
             $table->string('order')->nullable();
             $table->string('order_number')->nullable();
             $table->string('customer')->nullable();
             $table->unsignedBigInteger('entered_by');
             $table->string('serial')->nullable();
             $table->json('dwg')->nullable();
             $table->timestamp('closed_on')->nullable();
             $table->json('notification_emails')->nullable();
             $table->string('completed_drawing')->nullable();
             $table->unsignedBigInteger('claimed_by')->nullable();
             $table->text('closing_comment')->nullable();
             $table->text('description')->nullable();
             $table->string('pool_shape')->nullable();
             
             // Dimensions
             $table->integer('width_feet')->nullable();
             $table->integer('width_inches')->nullable();
             $table->integer('length_feet')->nullable();
             $table->integer('length_inches')->nullable();
             $table->integer('shallow_depth_feet')->nullable();
             $table->integer('shallow_depth_inches')->nullable();
             $table->integer('deep_depth_feet')->nullable();
             $table->integer('deep_depth_inches')->nullable();
             
             // Pool details
             $table->string('panel_line')->nullable();
             $table->string('dig_type')->nullable();
             
             // Corner details
             $table->string('corners')->nullable();
             $table->string('corner_size')->nullable();
             
             // Additional options
             $table->string('coping')->nullable();
             $table->string('deck_support')->nullable();
             $table->integer('deck_support_quantity')->nullable();
             $table->string('auto_cover')->nullable();
             $table->json('steps')->nullable();
             $table->json('benches')->nullable();
             $table->string('tanning_ledge')->default('no');
             $table->string('tanning_ledge_primary_location')->nullable();
             $table->string('tanning_ledge_secondary_location')->nullable();
             $table->json('skimmers')->nullable();
             $table->json('inlets')->nullable();
             $table->json('lights')->nullable();
             $table->json('ladders')->nullable();
             $table->string('layout_type')->default('hydra');
             $table->boolean('express_kit')->default(false);
             $table->timestamps();

             $table->foreign('entered_by')->references('id')->on('users')->onDelete('cascade');
             $table->foreign('claimed_by')->references('id')->on('users')->onDelete('set null');
         });
     }

    /**
     * Reverse the migrations.
     */
     public function down(): void
     {
         Schema::dropIfExists('layout_requests');
     }
};
