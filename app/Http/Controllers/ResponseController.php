<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

// class ResponseController extends Controller
// {
//     function Response1():string{
//         return redirect("/hello2");
//     }
//     function Response2():string{
//         return "Hello2";
//     }
// }

class ResponseController extends Controller
{
    function Response1(){
        return redirect("/hello2");
    }

    function Response2(){
        return "Hello2";
    }
}