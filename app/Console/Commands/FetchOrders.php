<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionReminderMail;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Mail;

class FetchOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-orders';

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
        $targetDate = Carbon::now()->addDays(7)->toDateString();
        $result = Order::whereDate("expire_date", $targetDate)->get();
        foreach ($result as $order) {
            Mail::send(new SubscriptionReminderMail($order->user_email));
        }
    }
}
