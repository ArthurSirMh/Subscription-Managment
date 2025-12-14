<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Traits\Timestamp;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class UserSubscriptionController extends Controller
{
    public function show_user_subscription(request $request)
    {
        $orders = [];
        $results = User::join('orders', 'users.id', '=', 'orders.user_id')
            ->select(
                'users.id as user_id',
                'users.name as username',
                'orders.name',
                'orders.subscription_id',
                'orders.expire_date',
                'orders.price',
                'orders.status',
                'users.phone',
                'users.created_at',
                'users.email'
            )->where("users.email", "like", "%$request->search%")->get();
        foreach ($results as $value) {
            $orders[] = [
                "id" => $value->user_id,
                "name" => $value->username,
                "revenue" => $value->price,
                "status" => $value->status,
                "joinDate" => $value->created_at,
                "email" => $value->email,
                "phone" => $value->phone,
                "expiryDate" => $value->expire_date,
                "daysRemaining" => (int) now()->diffInDays(Carbon::parse($value->expire_date)),
                "plan" => $value->name,
                "planName" => $value->name,
            ];
        }
        $total_active_subscription = Order::where('status', 1)->count();
        $total_deactive_subscription = Order::where('status', 0)->count();
        $subscriptions = Subscription::all();
        return view("user_subscription", [
            "orders" => $orders,
            "total_deactive_subscription" => $total_deactive_subscription,
            "total_active_subscription" => $total_active_subscription,
            "subscriptions" => $subscriptions
        ]);
    }
    public function form_create_order()
    {
        $subscriptions = Subscription::all();
        $users = User::all();
        return view("create-order", ["users" => $users, "subscriptions" => $subscriptions]);
    }
    public function create_order(Request $request)
    {
        $sub = Subscription::findOrFail($request->subscription_id);
        $user = User::findOrFail($request->user_id);
        $order = new Order();
        $order->user_id = $user->id;
        $order->day_time = $sub->day_time;
        $order->expire_date = Carbon::now()->addDays(intval($sub->day_time));
        $order->subscription_id = $sub->id;
        $order->name = $sub->name;
        $order->price = $sub->price;
        $order->save();
        return redirect()->route("show.user.subscription")->with("success", "");
    }
    public function edit_order(Request $request)
    {
        dd($request->all());
        $order = Order::findOrFail($request->id);
        $subsription = Subscription::findOrFail($request->subscription_id)->all([""]);
    }
}
