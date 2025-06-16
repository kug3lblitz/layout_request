<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

class TestAuthRedirect extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:auth-redirect {--url= : Specific URL to test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test authentication redirect functionality for email links';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Testing Authentication Redirect Functionality');
        $this->info('============================================');

        $baseUrl = config('app.url');
        
        // URLs to test - these are the ones typically linked in emails
        $testUrls = [
            '/request-details/1',
            '/requests/1', // backward compatibility
            '/dashboard',
            '/claimed-requests',
            '/new-request',
            '/incomplete-requests',
        ];

        // If specific URL provided, test only that one
        if ($specificUrl = $this->option('url')) {
            $testUrls = [$specificUrl];
        }

        $this->info('Testing redirect behavior for unauthenticated users...');
        $this->newLine();

        foreach ($testUrls as $url) {
            $this->testUrlRedirect($baseUrl, $url);
        }

        $this->newLine();
        $this->info('✅ Authentication redirect test completed!');
        $this->newLine();
        
        $this->comment('How it works:');
        $this->line('1. When unauthenticated users click email links, they are redirected to login');
        $this->line('2. The original URL is stored in the session as the "intended" URL');
        $this->line('3. After successful login, users are redirected to their original destination');
        $this->line('4. This prevents 404 errors and improves user experience');

        return Command::SUCCESS;
    }

    /**
     * Test redirect behavior for a specific URL
     */
    private function testUrlRedirect(string $baseUrl, string $path): void
    {
        $fullUrl = $baseUrl . $path;
        
        try {
            $this->line("Testing: {$path}");
            
            // Make request without authentication
            $response = Http::withoutRedirecting()->get($fullUrl);
            
            $statusCode = $response->status();
            
            if ($statusCode === 302) {
                $location = $response->header('Location');
                
                if (str_contains($location, '/login')) {
                    $this->line("  ✅ Correctly redirects to login");
                    $this->line("  📍 Redirect location: {$location}");
                } else {
                    $this->line("  ⚠️  Redirects but not to login: {$location}");
                }
            } elseif ($statusCode === 200) {
                $this->line("  ⚠️  Returns 200 (might be accessible without auth)");
            } elseif ($statusCode === 404) {
                $this->line("  ❌ Returns 404 (route not found)");
            } elseif ($statusCode === 500) {
                $this->line("  ❌ Server error (500)");
            } else {
                $this->line("  ❓ Unexpected status code: {$statusCode}");
            }
            
        } catch (\Exception $e) {
            $this->line("  ❌ Error testing URL: " . $e->getMessage());
        }
        
        $this->newLine();
    }
}