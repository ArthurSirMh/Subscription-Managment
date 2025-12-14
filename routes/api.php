<?php

use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;


route::post("/add-plan",[SubscriptionController::class,"add_plan"])->name("add-plan");
