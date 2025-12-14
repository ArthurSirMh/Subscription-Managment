<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function show_plan()
    {
        $user_active_subscription = Order::where("status", "=", "1")->count();
        $subcription = Subscription::all();
        foreach ($subcription as $value) {
            $subcriptions[] = [
                "id" => $value->id,
                "name" => $value->name,
                "price" => $value->price,
                "duration" => $value->day_time,
                "description" => $value->description,
                "active" => $value->is_active,
                "features" => []
            ];
        }
        if (empty($subcriptions)) {
            $subcriptions = [];
        }
        if (!$user_active_subscription) {
            $user_active_subscription = 0;
        }
        return view("show-sub", ["subscriptions" => $subcriptions, "total_user_active_subscription" => $user_active_subscription]);
    }
    public function form_add_plan()
    {
        return view("addplan");
    }
    public function add_plan(request $request)
    {
        $request->validate([
            "name" => "required",
            "price" => "required",
            "day_time" => "required",
        ]);
        if ($request->id) {
            Subscription::where("id", $request->id)->update($request->except("_token"));
        } else {
            Subscription::insert($request->except("_token"));
        }
        return redirect()->back()->with("success", "");
    }
    public function delete_plan(request $request)
    {
        Subscription::findOrFail($request->id)->delete();
        return back()->with("success", "");
    }
    public function form_edit_plan(Subscription $sub, request $request)
    {
        $subscription = $sub->findOrFail($request->id);
        return view("editplan", ["subscription" => $subscription]);
    }

    public function edit_status(Request $request, $id)
    {
        $subscription = Subscription::where("id", $id);
        if ($request->status == 1) {
            $subscription->update(["is_active" => 0]);
        } else {
            $subscription->update(["is_active" => 1]);
        }
        return redirect()->route("show.sub")->with("success", "");
    }
}
