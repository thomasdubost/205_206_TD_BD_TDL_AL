<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
Route::get('/', function () {
    return view('index');
});
Route::get('/login', fn ()=>view('auth.login'));
Route::post('/login', function (Request $request){
   $credentials = $request->validate([
       'username' => ['required','string'],
       'password' => ['required','string']
   ]);
   if (Auth::attempt($credentials, $request->boolean('remember'))){
       $request->session()->regenerate();
       Log::info("Logged in");
       return redirect()->intended('/');
   }
   return redirect(url()->query('/login',['error'=>1]))->withErrors(['username'=>'Invalid credentials.']);
});
Route::post('/logout', function(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    Log::info("Logged out");
    return redirect()->intended('/');

});
Route::get('/articles/{slug}', function (string $slug){
   return view("articles.$slug");
});
