<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\SubscriptionExpiryNotification;
use Illuminate\Console\Command;

class SendSubscriptionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-subscription-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send subscription expiry reminders to users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::query()
        ->where('subscription_ends_at', '<=', now()->addWeek())
        ->where('subscription_ends_at', '>', now())
        ->cursor(); 

        $count = 0;

        foreach ($users as $user) {
            $daysLeft = now()->diffInDays($user->subscription_ends_at);
            $user->notify(new SubscriptionExpiryNotification($daysLeft));
            $count++;
            
            $this->info("Sent reminder to {$user->email} ({$daysLeft} days left)");
        }

        $this->info("Completed! Sent {$count} reminders.");
        
        return Command::SUCCESS;
    }
}
