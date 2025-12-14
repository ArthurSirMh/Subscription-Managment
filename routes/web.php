<?php

use App\Http\Controllers\MailController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSubscriptionController;
use App\Models\Subscription;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('');
});

route::get("/send-email", [MailController::class, "index"])->name("send.email");
route::get('/login', [UserController::class, 'login'])->name('formlogin');
Route::post('/login', [UserController::class, 'check_login'])->name('login');

Route::middleware(['auth'])->group(function () {
    route::get('/', [UserController::class, 'index'])->name('main');

    Route::group(['prefix' => 'users'], function () {
        Route::get('/adduser', function () {
            return view('adduser');
        });
        Route::post('/adduser', [UserController::class, 'add_user'])->name('add.user');
        Route::get('/show-users', [UserController::class, 'show_users'])->name('show.users');
        Route::post('/edit-user', [UserController::class, 'edit_user'])->name("edit.user");
        Route::post('/delete-user/{id}', [UserController::class, 'delete_user'])->name("delete.user");
    });
    Route::group(['prefix' => 'subscription'], function () {
        Route::get('/show-plan', [SubscriptionController::class, "show_plan"])->name("show.sub");
        Route::get('/add-plan', [SubscriptionController::class, 'form_add_plan']);
        Route::post('/add-plan', [SubscriptionController::class, 'add_plan'])->name("add.plan");
        Route::post("/delete/{id}", [SubscriptionController::class, "delete_plan"])->name("delete.plan");
        Route::get("/edit/{id}", [SubscriptionController::class, "form_edit_plan"])->name("form.edit.plan");
        Route::post("/editplan", [SubscriptionController::class, "edit_plan"])->name('edit.plan');
        Route::post("/edit-status/{id}", [SubscriptionController::class, "edit_status"])->name('edit.status.plan');

    });
    Route::group(['prefix' => 'user-sunscription'], function () {
        Route::get('show-user-subscription', [UserSubscriptionController::class, "show_user_subscription"])->name("show.user.subscription");
        Route::get("/create-order", [UserSubscriptionController::class, "form_create_order"])->name("form.create.order");
        Route::post("/create-order", [UserSubscriptionController::class, "create_order"])->name("create.order");
        Route::post("/edit-order", [UserSubscriptionController::class, "edit_order"])->name("edit.order");
    });

});
