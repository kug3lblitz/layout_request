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
             $table->string('type');
             $table->boolean('express')->default(false);
             $table->string('priority')->default('normal');
             $table->string('dealer')->nullable();
             $table->string('order')->nullable();
             $table->string('customer')->nullable();
             $table->unsignedBigInteger('entered_by');
             $table->string('serial')->nullable();
             $table->string('dwg')->nullable();
             $table->timestamp('closed_on')->nullable();
             $table->unsignedBigInteger('claimed_by')->nullable();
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
