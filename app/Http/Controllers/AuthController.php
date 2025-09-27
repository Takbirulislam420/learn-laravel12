<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // for show Register page
    public function registerPage(){
        return view('register');
    }
    // for show login page
    public function loginPage(){
        return view('login');
    }
    // for register
    public function register(Request $request){
        // return $request->all();
        $request->validate([
    "name" => "required|string|max:255",
    "email" => "required|email|unique:" . User::class . ",email",
    "password" => "required|string|min:6|confirmed"
        ]);

        User::create(
            [
                "name"=>$request->name,
                "email"=>$request->email,
                "password"=>Hash::make($request->password)
            ]
        );
        return redirect('/login-page')->with("success","Registation successfull, please Log in");
    }

    public function login(Request $request)
    {
    // Validate request data
    $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);
    

    // Find user by email
    $user = User::where("email", $request->email)->first();

    // Check if user exists and password is correct
    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors(["email" => "Invalid credentials"])->withInput();
    }

    // Set cookies and redirect
    return redirect("/dashboard-page")
        ->withCookie(cookie("user_id", $user->id, 60))
        ->withCookie(cookie("user_name", $user->name, 60));
    }


    public function logout(){
        return redirect("/login-page")
        ->withCookie(cookie()->forget("user_id"))
        ->withCookie(cookie()->forget("user_name"));
    }
}
