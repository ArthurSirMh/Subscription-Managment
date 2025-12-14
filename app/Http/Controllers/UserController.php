<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscription;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all()->count();
        $user_subescription = Order::all()->count();
        $subscription = Subscription::all()->count();
        return view("main", ["total_user_subscriptions" => $user_subescription, "total_users" => $users, "total_sub" => $subscription]);
    }
    public function login()
    {
        return view("login");
    }
    public function check_login(request $request)
    {
        $user = User::where("email", $request->email)->first();
        if (!$user) {
            return "user not found";
        }
        if ($user->password == $request->password) {
            $token = $user->createToken('MyAppToken')->plainTextToken;
            Auth::login($user);
            session(['api_token' => $token]);
            return redirect()->route('main');
        } else {
            return 'password is not ture';
        }
    }
    public function show_users(request $request)
    {
        $users = [];
        $subscriptions = [];
        $subscriptions = Subscription::all();
        $user = User::where("email", "like", "%$request->search%")->get();
        foreach ($user as $value) {
            $users[] = [
                "id" => $value->id,
                "name" => $value->name,
                "email" => $value->email,
                "phone" => $value->phone,
                "revenue" => $value->price,

            ];
        }
        return view("show-users", ["users" => $users, "subscriptions" => $subscriptions]);
    }
    public function add_user(request $request)
    {
        $request->validate([
            "email" => "required",
            "password" => "required",
            "name" => "required",
            "phone" => "required"
        ]);
        $user = User::where("email", $request->email)->orWhere("phone", $request->phone)->first();

        if ($user) {
            return redirect()->route("add.user")->with("error", "email or phone has exist");
        }
        $user = User::insert($request->except(["_token"]));
        return redirect()->route("show.users")->with("success", "");
    }
    public function edit_user(Request $request)
    {
        $request->validate([
            "email" => "required",
            "phone" => "required",
            "name" => "required"
        ]);
        User::where("id", $request->user_id)->update($request->except(["_token", "user_id"]));
        return redirect()->back()->with("success", "");
    }
    public function delete_user($id)
    {
        User::where("id", $id)->delete();
        return redirect()->back()->with("success", "");
    }
}
