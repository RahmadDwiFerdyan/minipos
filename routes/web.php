<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

Route::get("/", [AuthController::class, "showLogin"])->name("login");
Route::post("/login", [AuthController::class, "login"])->name("login.process");
Route::post("/logout", [AuthController::class, "logout"])->name("logout");

Route::middleware("auth")->group(function () {
  Route::get("/dashboard", [DashboardController::class, "index"])->name(
    "dashboard"
  );
  Route::resource("categories", CategoryController::class);
  Route::resource("products", ProductController::class);
  Route::resource("customers", CustomerController::class);
  Route::resource("transactions", TransactionController::class);
  Route::get("/reports", [ReportController::class, "index"])->name(
    "reports.index"
  );
});
