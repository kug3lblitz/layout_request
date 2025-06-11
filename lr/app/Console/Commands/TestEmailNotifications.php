<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\LayoutRequest;
use App\Models\Comment;
use App\Services\LayoutRequestNotificationService;
use App\Notifications\NewLayoutRequestNotification;
use App\Notifications\CompletedDrawingNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmailNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email-notifications {--type=all : Type of notification to test (all, new-request, status-change, comment, completed)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email notification functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        
        $this->info('Testing Email Notification System');
        $this->info('Current mail driver: ' . config('mail.default'));
        $this->info('From address: ' . config('mail.from.address'));
        $this->line('');

        // Check if we have test data
        $testUser = User::where('email', 'test@example.com')->first();
        if (!$testUser) {
            $this->warn('No test user found. Creating one...');
            $testUser = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => 'manager'
            ]);
            $this->info('Created test user: test@example.com');
        }

        $testRequest = LayoutRequest::first();
        if (!$testRequest) {
            $this->warn('No layout requests found. Creating a test request...');
            $testRequest = LayoutRequest::create([
                'customer' => 'Test Customer',
                'entered_by' => $testUser->id,
                'status' => 'open',
                'type' => 'new_pool',
                'pool_shape' => 'rectangle',
                'width_feet' => 20,
                'length_feet' => 40,
                'shallow_depth_feet' => 4,
                'deep_depth_feet' => 8,
                'description' => 'Test layout request for email notification testing'
            ]);
            $this->info('Created test layout request');
        }

        $notificationService = new LayoutRequestNotificationService();

        switch ($type) {
            case 'new-request':
                $this->testNewRequestNotification($testRequest, $testUser);
                break;
            case 'status-change':
                $this->testStatusChangeNotification($testRequest, $testUser, $notificationService);
                break;
            case 'comment':
                $this->testCommentNotification($testRequest, $testUser, $notificationService);
                break;
            case 'completed':
                $this->testCompletedNotification($testRequest, $testUser, $notificationService);
                break;
            case 'all':
            default:
                $this->testNewRequestNotification($testRequest, $testUser);
                $this->testStatusChangeNotification($testRequest, $testUser, $notificationService);
                $this->testCommentNotification($testRequest, $testUser, $notificationService);
                $this->testCompletedNotification($testRequest, $testUser, $notificationService);
                break;
        }

        $this->line('');
        $this->info('Email tests completed!');
        
        if (config('mail.default') === 'log') {
            $this->warn('Emails are being logged to: storage/logs/laravel.log');
            $this->info('To view logged emails, run: tail -f storage/logs/laravel.log | grep -A 20 "Sending Mail"');
        }

        $this->line('');
        $this->comment('To send real emails, update your .env file:');
        $this->comment('MAIL_MAILER=smtp');
        $this->comment('MAIL_HOST=your-smtp-host');
        $this->comment('MAIL_PORT=587');
        $this->comment('MAIL_USERNAME=your-email');
        $this->comment('MAIL_PASSWORD=your-password');
        $this->comment('MAIL_FROM_ADDRESS=your-from-email@domain.com');
    }

    private function testNewRequestNotification(LayoutRequest $request, User $user)
    {
        $this->line('🔔 Testing New Request Notification...');
        
        try {
            $user->notify(new NewLayoutRequestNotification($request));
            $this->info('✅ New request notification sent successfully');
        } catch (\Exception $e) {
            $this->error('❌ Failed to send new request notification: ' . $e->getMessage());
            Log::error('Email test failed', ['error' => $e->getMessage()]);
        }
    }

    private function testStatusChangeNotification(LayoutRequest $request, User $user, LayoutRequestNotificationService $service)
    {
        $this->line('🔔 Testing Status Change Notification...');
        
        try {
            $service->notifyStatusChange(
                $request,
                'claimed',
                $user,
                'open',
                'claimed',
                null,
                $user,
                ['additional-test@example.com']
            );
            $this->info('✅ Status change notification sent successfully');
        } catch (\Exception $e) {
            $this->error('❌ Failed to send status change notification: ' . $e->getMessage());
            Log::error('Email test failed', ['error' => $e->getMessage()]);
        }
    }

    private function testCommentNotification(LayoutRequest $request, User $user, LayoutRequestNotificationService $service)
    {
        $this->line('🔔 Testing Comment Notification...');
        
        try {
            // Create a test comment
            $comment = Comment::create([
                'layout_request_id' => $request->id,
                'user_id' => $user->id,
                'comment' => 'This is a test comment for email notification testing.',
                'comment_type' => 'general'
            ]);

            $service->notifyNewComment(
                $request,
                $comment,
                $user,
                ['comment-test@example.com']
            );
            $this->info('✅ Comment notification sent successfully');
        } catch (\Exception $e) {
            $this->error('❌ Failed to send comment notification: ' . $e->getMessage());
            Log::error('Email test failed', ['error' => $e->getMessage()]);
        }
    }

    private function testCompletedNotification(LayoutRequest $request, User $user, LayoutRequestNotificationService $service)
    {
        $this->line('🔔 Testing Completed Drawing Notification...');
        
        try {
            // Create a dummy PDF file path for testing
            $testPdfPath = 'test-drawings/test-completed-drawing.pdf';
            
            // Create the directory if it doesn't exist
            $fullPath = storage_path('app/public/' . $testPdfPath);
            $directory = dirname($fullPath);
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Create a simple test PDF content
            if (!file_exists($fullPath)) {
                file_put_contents($fullPath, '%PDF-1.4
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
>>
endobj
xref
0 4
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
trailer
<<
/Size 4
/Root 1 0 R
>>
startxref
190
%%EOF');
            }

            $service->notifyRequestClosed(
                $request,
                $testPdfPath,
                $user,
                ['completed-test@example.com'],
                true
            );
            $this->info('✅ Completed drawing notification sent successfully');
            
            // Clean up test file
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        } catch (\Exception $e) {
            $this->error('❌ Failed to send completed notification: ' . $e->getMessage());
            Log::error('Email test failed', ['error' => $e->getMessage()]);
        }
    }
}