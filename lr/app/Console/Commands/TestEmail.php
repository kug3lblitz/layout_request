<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email? : The email address to send test email to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to verify email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if (!$email) {
            // Try to get an email from the database
            $user = User::first();
            if ($user) {
                $email = $user->email;
                $this->info("Using email from database: {$email}");
            } else {
                $email = $this->ask('Enter email address to send test to:');
            }
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address provided.');
            return 1;
        }

        $this->info("Sending test email to: {$email}");
        
        try {
            Mail::raw('This is a test email from Layout Request Service. If you received this, your email configuration is working correctly!', function ($message) use ($email) {
                $message->to($email)
                       ->subject('Test Email - Layout Request Service')
                       ->from(config('mail.from.address'), config('mail.from.name'));
            });

            $this->info('✅ Test email sent successfully!');
            $this->info('📧 Check the inbox for: ' . $email);
            
            if (config('mail.mailer') === 'smtp' && config('mail.host') === 'lr-mailpit') {
                $this->warn('⚠️  You are using Mailpit (development). Check http://localhost:8025 to view the email.');
                $this->warn('⚠️  This will NOT work in production. You need to configure a real mail service.');
            }
            
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Failed to send test email!');
            $this->error('Error: ' . $e->getMessage());
            
            $this->newLine();
            $this->info('💡 Troubleshooting tips:');
            $this->line('1. Check your .env mail configuration');
            $this->line('2. Verify your mail service credentials');
            $this->line('3. Ensure your domain/email is verified with your mail service');
            $this->line('4. Check application logs for more details');
            
            return 1;
        }
    }
}