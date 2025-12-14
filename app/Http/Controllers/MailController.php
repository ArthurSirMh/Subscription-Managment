<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmail;
use App\Mail\SubscriptionReminderMail;
use Illuminate\Http\Request;
use Mail;

class MailController extends Controller
{
    public function index()
    {
        SendEmail::dispatch();
    }
}
