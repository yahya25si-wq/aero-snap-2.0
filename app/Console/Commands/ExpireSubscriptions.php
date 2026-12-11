<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';

    protected $description = 'Mark subscriptions whose end date has passed as expired';

    public function handle(): int
    {
        $n = Subscription::where('status', 'active')->whereNotNull('ends_at')->where('ends_at', '<=', now())->update(['status' => 'expired']);
        $this->info("Expired {$n} subscription(s).");

        return self::SUCCESS;
    }
}
