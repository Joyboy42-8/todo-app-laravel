<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UserRequest $request)
    {
        $credentials = $request->validated();
        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route("taches.index")->with("success", "Welcome Back !");
        }

        return back()->withErrors([
            'email' => 'Les identifiants sont incorrects.',
        ]);
    }
}
