<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LayoutRequest;
use App\Models\User;
use App\Models\Comment;
use App\Notifications\NewLayoutRequestNotification;
use App\Notifications\LayoutRequestStatusUpdateNotification;
use App\Notifications\NewCommentNotification;
use App\Notifications\CompletedDrawingNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;

class TestNotificationContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:notification-content {--email=test@example.com : Email to send test notifications to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test notification content and email templates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testEmail = $this->option('email');

        $this->info('Testing Layout Request Notification Content');
        $this->info('==========================================');
        $this->info('Email Driver: ' . config('mail.default'));
        $this->info('From Address: ' . config('mail.from.address'));
        $this->info('Test Email: ' . $testEmail);
        $this->line('');

        // Create mock objects for testing
        $mockUser = $this->createMockUser();
        $mockRequest = $this->createMockLayoutRequest($mockUser);
        $mockComment = $this->createMockComment($mockUser, $mockRequest);

        $this->testNewRequestNotification($mockRequest, $testEmail);
        $this->testStatusUpdateNotification($mockRequest, $mockUser, $testEmail);
        $this->testCommentNotification($mockRequest, $mockComment, $mockUser, $testEmail);
        $this->testCompletedDrawingNotification($mockRequest, $testEmail);

        $this->line('');
        $this->info('✅ All notification tests completed!');
        
        if (config('mail.default') === 'smtp' && config('mail.mailers.smtp.port') == 1025) {
            $this->info('🌐 View emails in Mailpit: http://localhost:8025');
        } elseif (config('mail.default') === 'log') {
            $this->info('📝 Check logged emails: tail -f storage/logs/laravel.log');
        }

        return Command::SUCCESS;
    }

    private function createMockUser(): User
    {
        $user = new User();
        $user->id = 1;
        $user->name = 'John Manager';
        $user->email = 'manager@company.com';
        $user->role = 'manager';
        
        return $user;
    }

    private function createMockLayoutRequest(User $user): LayoutRequest
    {
        $request = new LayoutRequest();
        $request->id = 123;
        $request->customer = 'ABC Pool Company';
        $request->status = 'open';
        $request->type = 'new_pool';
        $request->pool_shape = 'rectangle';
        $request->width_feet = 20;
        $request->width_inches = 6;
        $request->length_feet = 40;
        $request->length_inches = 0;
        $request->shallow_depth_feet = 4;
        $request->shallow_depth_inches = 0;
        $request->deep_depth_feet = 8;
        $request->deep_depth_inches = 6;
        $request->description = 'Custom pool layout for residential backyard with specific landscaping requirements.';
        $request->express_kit = true;
        $request->priority = 'urgent';
        $request->dealer = 'Premium Pools Inc.';
        $request->order_number = 'ORD-2024-001';
        $request->entered_by = $user->id;
        $request->created_at = now();
        
        // Mock the relationship
        $request->setRelation('enteredBy', $user);
        
        return $request;
    }

    private function createMockComment(User $user, LayoutRequest $request): Comment
    {
        $comment = new Comment();
        $comment->id = 1;
        $comment->layout_request_id = $request->id;
        $comment->user_id = $user->id;
        $comment->comment = 'I have reviewed the initial requirements and have a few questions about the deck support specifications. Can we schedule a call to discuss the engineering requirements?';
        $comment->comment_type = 'question';
        $comment->created_at = now();
        
        // Mock the relationship
        $comment->setRelation('user', $user);
        
        return $comment;
    }

    private function testNewRequestNotification(LayoutRequest $request, string $email): void
    {
        $this->info('🔔 Testing New Request Notification...');
        
        try {
            Notification::route('mail', $email)
                ->notify(new NewLayoutRequestNotification($request));
                
            $this->info('   ✅ New request notification sent');
        } catch (\Exception $e) {
            $this->error('   ❌ Failed: ' . $e->getMessage());
        }
    }

    private function testStatusUpdateNotification(LayoutRequest $request, User $user, string $email): void
    {
        $this->info('🔔 Testing Status Update Notification...');
        
        try {
            Notification::route('mail', $email)
                ->notify(new LayoutRequestStatusUpdateNotification(
                    $request,
                    'claimed',
                    $user,
                    'open',
                    'claimed',
                    null,
                    $user
                ));
                
            $this->info('   ✅ Status update notification sent');
        } catch (\Exception $e) {
            $this->error('   ❌ Failed: ' . $e->getMessage());
        }
    }

    private function testCommentNotification(LayoutRequest $request, Comment $comment, User $user, string $email): void
    {
        $this->info('🔔 Testing Comment Notification...');
        
        try {
            Notification::route('mail', $email)
                ->notify(new NewCommentNotification(
                    $request,
                    $comment,
                    $user
                ));
                
            $this->info('   ✅ Comment notification sent');
        } catch (\Exception $e) {
            $this->error('   ❌ Failed: ' . $e->getMessage());
        }
    }

    private function testCompletedDrawingNotification(LayoutRequest $request, string $email): void
    {
        $this->info('🔔 Testing Completed Drawing Notification...');
        
        try {
            // Create a test PDF file
            $testPdfPath = 'test-drawings/test-layout-' . $request->id . '.pdf';
            $fullPath = storage_path('app/public/' . $testPdfPath);
            $directory = dirname($fullPath);
            
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Create a minimal valid PDF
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
>>
endobj
4 0 obj
<<
/Length 44
>>
stream
BT
/F1 12 Tf
72 720 Td
(Test Layout Drawing) Tj
ET
endstream
endobj
xref
0 5
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000208 00000 n 
trailer
<<
/Size 5
/Root 1 0 R
>>
startxref
301
%%EOF';
            
            file_put_contents($fullPath, $pdfContent);
            
            Notification::route('mail', $email)
                ->notify(new CompletedDrawingNotification(
                    $request,
                    $testPdfPath,
                    true
                ));
                
            $this->info('   ✅ Completed drawing notification sent (with PDF attachment)');
            
            // Clean up test file
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
            
        } catch (\Exception $e) {
            $this->error('   ❌ Failed: ' . $e->getMessage());
        }
    }
}