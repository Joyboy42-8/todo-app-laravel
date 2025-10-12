<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\TacheController;
use Illuminate\Support\Facades\Route;

// Password = "Liberty@"

Route::view('/', "welcome")->name("welcome");

Route::post("/login", LoginController::class)->name("login");
Route::post("/logout", LogoutController::class)->name("logout");

Route::middleware("auth")->group(function() {
    Route::controller(TacheController::class)
    ->name("taches.")
    ->prefix("taches")
    ->group(function() {
        Route::get("archives", "archives")->name("corbeille");
        Route::post("/{id}/restore", "restore")->name("restore");
        Route::post("/{tache}/done", "done")->name("done");
        Route::delete("/{id}/delete", "delete")->name("delete");
        Route::get("/stats", "stats")->name("stats");
    });
    Route::resource("taches", TacheController::class)->parameters(["taches" => "tache"]);
});
