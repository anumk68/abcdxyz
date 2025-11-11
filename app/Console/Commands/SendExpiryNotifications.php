<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Domains; // your domain/hosting model
use App\Models\NotificationEmail;
use App\Models\Action; // your toggle settings
use Carbon\Carbon;

class SendExpiryNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:expiring-domains';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // ✅ Check toggle
        $settings = Action::first();
        if (!$settings || !$settings->automated_email) {
            $this->info('Automated emails are disabled. Skipping...');
            return;
        }

        $today = Carbon::today();
        $daysBefore = [15, 7, 3];

        foreach ($daysBefore as $days) {
            $targetDate = $today->copy()->addDays($days);

            // Fetch domains expiring in exactly $days
            $expiringDomains = Domains::whereDate('expiration_date', $targetDate)->get();

            if ($expiringDomains->isNotEmpty()) {
                $emails = NotificationEmail::pluck('email')->toArray();

                Mail::send('mail_pages.expiring_domains', compact('expiringDomains', 'days'), function ($message) use ($emails, $days) {
                    $message->to($emails)
                            ->subject("Domains Expiring in {$days} Days");
                });

                $this->info("Emails sent for {$days}-day notification.");
            }
        }
    }
}
