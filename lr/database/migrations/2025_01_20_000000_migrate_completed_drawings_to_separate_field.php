<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, ensure the completed_drawing column exists
        if (!Schema::hasColumn('layout_requests', 'completed_drawing')) {
            Schema::table('layout_requests', function (Blueprint $table) {
                $table->string('completed_drawing')->nullable()->after('dwg');
            });
        }

        // Migrate existing completed drawings from dwg field to completed_drawing field
        // This handles cases where completed drawings were stored in the dwg field
        $closedRequests = DB::table('layout_requests')
            ->where('status', 'closed')
            ->whereNotNull('dwg')
            ->whereNull('completed_drawing')
            ->get();

        foreach ($closedRequests as $request) {
            $dwgData = json_decode($request->dwg, true);
            
            if (is_array($dwgData) && !empty($dwgData)) {
                // Look for PDF files in the attachments (likely completed drawings)
                $pdfFiles = array_filter($dwgData, function($path) {
                    return is_string($path) && 
                           (str_ends_with(strtolower($path), '.pdf') || 
                            str_contains(strtolower($path), 'completed_drawings'));
                });
                
                if (!empty($pdfFiles)) {
                    // Take the last PDF file as the completed drawing
                    $completedDrawing = end($pdfFiles);
                    
                    // Update the completed_drawing field
                    DB::table('layout_requests')
                        ->where('id', $request->id)
                        ->update(['completed_drawing' => $completedDrawing]);
                    
                    // Remove the completed drawing from the dwg field to keep only original attachments
                    $remainingAttachments = array_filter($dwgData, function($path) use ($completedDrawing) {
                        return $path !== $completedDrawing;
                    });
                    
                    // Update dwg field with remaining attachments
                    DB::table('layout_requests')
                        ->where('id', $request->id)
                        ->update(['dwg' => !empty($remainingAttachments) ? json_encode(array_values($remainingAttachments)) : null]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Move completed drawings back to dwg field if needed
        $requestsWithCompletedDrawings = DB::table('layout_requests')
            ->whereNotNull('completed_drawing')
            ->get();

        foreach ($requestsWithCompletedDrawings as $request) {
            $dwgData = $request->dwg ? json_decode($request->dwg, true) : [];
            if (!is_array($dwgData)) {
                $dwgData = [];
            }
            
            // Add the completed drawing back to the dwg field
            $dwgData[] = $request->completed_drawing;
            
            DB::table('layout_requests')
                ->where('id', $request->id)
                ->update([
                    'dwg' => json_encode($dwgData),
                    'completed_drawing' => null
                ]);
        }

        // Drop the completed_drawing column
        Schema::table('layout_requests', function (Blueprint $table) {
            $table->dropColumn('completed_drawing');
        });
    }
};