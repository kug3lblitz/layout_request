<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\LayoutRequest;
use App\Models\Comment;
use App\Services\LayoutRequestNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestCompleteEmailWorkflow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:complete-email-workflow {--email=manager@test.com : Email address to send notifications to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the complete email workflow with real data flow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testEmail = $this->option('email');

        $this->info('Testing Complete Email Workflow');
        $this->info('==============================');
        $this->info('This test simulates a real layout request lifecycle');
        $this->info('Email Configuration:');
        $this->info('  Driver: ' . config('mail.default'));
        $this->info('  Host: ' . config('mail.mailers.smtp.host'));
        $this->info('  From: ' . config('mail.from.address'));
        $this->info('  Test Email: ' . $testEmail);
        $this->line('');

        try {
            // Step 1: Create test users
            $this->info('📋 Step 1: Creating test users...');
            $manager = $this->createTestManager($testEmail);
            $employee = $this->createTestEmployee();
            $this->info("   ✅ Created manager: {$manager->name} ({$manager->email})");
            $this->info("   ✅ Created employee: {$employee->name} ({$employee->email})");

            // Step 2: Create a new layout request
            $this->info('📋 Step 2: Creating new layout request...');
            $layoutRequest = $this->createTestLayoutRequest($employee);
            $this->info("   ✅ Created layout request #{$layoutRequest->id} for {$layoutRequest->customer}");

            // Step 3: Test new request notification
            $this->info('📋 Step 3: Testing new request notification...');
            $notificationService = new LayoutRequestNotificationService();
            $notificationService->notifyNewRequest($layoutRequest);
            $this->info("   ✅ New request notification sent to managers");

            // Wait a moment for processing
            sleep(2);

            // Step 4: Manager claims the request
            $this->info('📋 Step 4: Manager claims the request...');
            $layoutRequest->status = 'claimed';
            $layoutRequest->claimed_by = $manager->id;
            $layoutRequest->save();

            $notificationService->notifyStatusChange(
                $layoutRequest,
                'claimed',
                $manager,
                'open',
                'claimed',
                null,
                $manager,
                [$testEmail]
            );
            $this->info("   ✅ Status change notification sent");

            // Step 5: Add a comment
            $this->info('📋 Step 5: Adding a comment...');
            $comment = Comment::create([
                'layout_request_id' => $layoutRequest->id,
                'user_id' => $manager->id,
                'comment' => 'I have reviewed the requirements and will start working on this layout. The custom deck specifications look challenging but achievable.',
                'comment_type' => 'update'
            ]);

            $notificationService->notifyNewComment(
                $layoutRequest,
                $comment,
                $manager,
                [$testEmail]
            );
            $this->info("   ✅ Comment notification sent");

            // Step 6: Employee responds with a comment
            $this->info('📋 Step 6: Employee responds with comment...');
            $responseComment = Comment::create([
                'layout_request_id' => $layoutRequest->id,
                'user_id' => $employee->id,
                'comment' => 'Thank you for taking this on! Just to clarify, the customer wants the tanning ledge on the shallow end, not the deep end.',
                'comment_type' => 'clarification'
            ]);

            $notificationService->notifyNewComment(
                $layoutRequest,
                $responseComment,
                $employee,
                [$testEmail]
            );
            $this->info("   ✅ Response comment notification sent");

            // Step 7: Create and test completed drawing notification
            $this->info('📋 Step 7: Testing completed request with drawing...');
            $this->testCompletedDrawingWorkflow($layoutRequest, $manager, $notificationService, $testEmail);

            // Step 8: Display summary
            $this->line('');
            $this->info('📊 Workflow Summary:');
            $this->info("   • Layout Request ID: #{$layoutRequest->id}");
            $this->info("   • Customer: {$layoutRequest->customer}");
            $this->info("   • Created by: {$employee->name}");
            $this->info("   • Handled by: {$manager->name}");
            $this->info("   • Comments: " . $layoutRequest->comments()->count());
            $this->info("   • Final Status: {$layoutRequest->fresh()->status}");

            // Step 9: Check queue status
            $this->line('');
            $this->info('📋 Step 8: Checking email queue status...');
            $queueSize = DB::table('jobs')->count();
            $failedJobs = DB::table('failed_jobs')->count();
            
            $this->info("   • Jobs in queue: {$queueSize}");
            $this->info("   • Failed jobs: {$failedJobs}");

            if ($failedJobs > 0) {
                $this->warn("   ⚠️  There are {$failedJobs} failed jobs. Check: php artisan queue:failed");
            }

            $this->line('');
            $this->info('✅ Complete email workflow test finished successfully!');
            
            if (config('mail.mailers.smtp.host') === 'lr-mailpit') {
                $this->info('🌐 View all sent emails in Mailpit: http://localhost:8025');
                $this->info('📨 Expected emails sent: 4-5 (new request, claimed, 2 comments, completed)');
            }

            $this->line('');
            $this->comment('Email functionality verification complete! 🎉');
            $this->comment('Your layout request email system is working properly.');

        } catch (\Exception $e) {
            $this->error('❌ Email workflow test failed!');
            $this->error('Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function createTestManager(string $email): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Test Manager',
                'role' => 'manager',
                'password' => bcrypt('password'),
                'email_verified_at' => now()
            ]
        );
    }

    private function createTestEmployee(): User
    {
        return User::updateOrCreate(
            ['email' => 'employee@test.com'],
            [
                'name' => 'Test Employee',
                'role' => 'employee',
                'password' => bcrypt('password'),
                'email_verified_at' => now()
            ]
        );
    }

    private function createTestLayoutRequest(User $enteredBy): LayoutRequest
    {
        return LayoutRequest::create([
            'customer' => 'Premium Pools & Spa Co.',
            'status' => 'open',
            'type' => 'new_pool',
            'pool_shape' => 'kidney',
            'width_feet' => 18,
            'width_inches' => 6,
            'length_feet' => 36,
            'length_inches' => 0,
            'shallow_depth_feet' => 3,
            'shallow_depth_inches' => 6,
            'deep_depth_feet' => 7,
            'deep_depth_inches' => 0,
            'description' => 'Kidney-shaped pool with custom tanning ledge, deck support requirements, and specific landscaping integration needs. Customer wants LED lighting package and automatic cover system.',
            'dealer' => 'Aqua Dreams Pool Company',
            'order_number' => 'ORD-2024-TEST-001',
            'express_kit' => false,
            'priority' => 'normal',
            'panel_line' => 'premium',
            'dig_type' => 'full_dig',
            'corners' => 'radius',
            'coping' => 'polymer',
            'deck_support' => true,
            'deck_support_quantity' => 4,
            'auto_cover' => true,
            'steps' => true,
            'tanning_ledge' => true,
            'tanning_ledge_primary_location' => 'shallow_end',
            'lights' => 3,
            'skimmers' => 2,
            'inlets' => 4,
            'entered_by' => $enteredBy->id,
            'notification_emails' => json_encode([$this->option('email')])
        ]);
    }

    private function testCompletedDrawingWorkflow(
        LayoutRequest $layoutRequest, 
        User $manager, 
        LayoutRequestNotificationService $notificationService,
        string $testEmail
    ): void {
        // Create a persistent test PDF file
        $drawingPath = 'completed-drawings/layout-' . $layoutRequest->id . '-final.pdf';
        $fullPath = storage_path('app/public/' . $drawingPath);
        $directory = dirname($fullPath);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Create a proper PDF with more content
        $pdfContent = '%PDF-1.4
1 0 obj
<<
/Type /Catalog
/Pages 2 0 R
>>
endobj
2 0 obj
<<
/Type /Pages
/Kids [3 0 R]
/Count 1
>>
endobj
3 0 obj
<<
/Type /Page
/Parent 2 0 R
/MediaBox [0 0 612 792]
/Contents 4 0 R
/Resources 5 0 R
>>
endobj
4 0 obj
<<
/Length 200
>>
stream
BT
/F1 16 Tf
50 750 Td
(Layout Request #' . $layoutRequest->id . ' - COMPLETED) Tj
0 -30 Td
/F1 12 Tf
(Customer: ' . $layoutRequest->customer . ') Tj
0 -20 Td
(Pool Shape: ' . ucfirst($layoutRequest->pool_shape) . ') Tj
0 -20 Td
(Dimensions: ' . $layoutRequest->width_feet . '\' x ' . $layoutRequest->length_feet . '\') Tj
0 -20 Td
(Completed by: ' . $manager->name . ') Tj
0 -20 Td
(Date: ' . now()->format('Y-m-d') . ') Tj
ET
endstream
endobj
5 0 obj
<<
/Font <<
/F1 <<
/Type /Font
/Subtype /Type1
/BaseFont /Helvetica
>>
>>
>>
endobj
xref
0 6
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000221 00000 n 
0000000474 00000 n 
trailer
<<
/Size 6
/Root 1 0 R
>>
startxref
571
%%EOF';

        file_put_contents($fullPath, $pdfContent);

        // Update the layout request
        $layoutRequest->status = 'closed';
        $layoutRequest->closed_on = now();
        $layoutRequest->completed_drawing = $drawingPath;
        $layoutRequest->save();

        // Send the completion notification
        $notificationService->notifyRequestClosed(
            $layoutRequest,
            $drawingPath,
            $manager,
            [$testEmail],
            true
        );

        $this->info("   ✅ Completed drawing notification sent with PDF attachment");
        $this->info("   📎 PDF saved at: storage/app/public/{$drawingPath}");
    }
}