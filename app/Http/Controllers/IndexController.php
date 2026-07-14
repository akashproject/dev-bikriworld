<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            $request->session()->get("userData");
            $contentMain = (object) ['enable_otp' => 1];
            return view("index", compact("contentMain"));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }
}
