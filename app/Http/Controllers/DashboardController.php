<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function dashboardPage(Request $request){
        $userName=$request->cookie("user_name");
        return view("dashboard",["name"=>$userName]);
    }
}
