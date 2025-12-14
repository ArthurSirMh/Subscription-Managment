<?php

namespace App\Jobs;

use App\Mail\SubscriptionReminderMail;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Mail;

class SendEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $targetDate = Carbon::now()->addDays(7)->toDateString();
        $data = Order::with('user')->whereDate('expire_date', $targetDate)->get();
        foreach ($data as $item) {
            Mail::send(new SubscriptionReminderMail($item->user->email));
        }
    }
}
