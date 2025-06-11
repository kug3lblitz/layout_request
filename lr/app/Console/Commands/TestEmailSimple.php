<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Message;

class TestEmailSimple extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email-simple {email? : Email address to send test to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a simple test email to verify email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testEmail = $this->argument('email') ?: 'test@example.com';
        
        $this->info('Testing Email Configuration');
        $this->info('========================');
        $this->info('Mail Driver: ' . config('mail.default'));
        $this->info('Mail Host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail Port: ' . config('mail.mailers.smtp.port'));
        $this->info('From Address: ' . config('mail.from.address'));
        $this->info('From Name: ' . config('mail.from.name'));
        $this->line('');

        $this->info("Sending test email to: {$testEmail}");

        try {
            Mail::raw('This is a test email from the Layout Request System. If you receive this, your email configuration is working correctly!', function (Message $message) use ($testEmail) {
                $message->to($testEmail)
                        ->subject('Layout Request System - Email Test')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            $this->info('✅ Test email sent successfully!');
            
            if (config('mail.default') === 'log') {
                $this->line('');
                $this->warn('📝 Since you\'re using the "log" mail driver, check your log file:');
                $this->comment('tail -f storage/logs/laravel.log | grep -A 10 "Sending Mail"');
                $this->line('');
                $this->comment('To send real emails, update your .env file with SMTP settings:');
                $this->comment('MAIL_MAILER=smtp');
                $this->comment('MAIL_HOST=your-smtp-host.com');
                $this->comment('MAIL_PORT=587');
                $this->comment('MAIL_USERNAME=your-email@domain.com');
                $this->comment('MAIL_PASSWORD=your-password');
                $this->comment('MAIL_FROM_ADDRESS=your-from-email@domain.com');
                $this->comment('MAIL_FROM_NAME="Your Company Name"');
            }

        } catch (\Exception $e) {
            $this->error('❌ Failed to send test email!');
            $this->error('Error: ' . $e->getMessage());
            
            $this->line('');
            $this->comment('Common issues and solutions:');
            $this->comment('1. Check your SMTP credentials in .env file');
            $this->comment('2. Verify SMTP host and port are correct');
            $this->comment('3. Enable "Less secure app access" if using Gmail');
            $this->comment('4. Check firewall settings for SMTP ports');
            $this->comment('5. For Gmail, use app-specific password instead of account password');
            
            return Command::FAILURE;
        }

        $this->line('');
        $this->info('Email test completed successfully!');
        
        return Command::SUCCESS;
    }
}