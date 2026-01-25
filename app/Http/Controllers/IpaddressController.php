<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IpaddressController extends Controller
{
    function IPAddress(Request $request): string{
        
        return $request->ip();
    }
    function ContentNegotiation(Request $request): bool{

        if($request->accepts(['text/html'])){
            return true;
        }else{
            return false;
        }
        
        // return $request->getAcceptableContentTypes();
    }

    function Cookies(Request $request): string{
        return $request->cookie("Cookie_1");
    }
}
