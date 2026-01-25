<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CookieController extends Controller
{
    function Cookies(){
        $name="token";
        $value="12345abcdef";
        $minutes=60;
        $path="/";
        $domain=$_SERVER['SERVER_NAME'];
        $secure=false;
        $httpOnly=true;

        return response('hi')->cookie($name, $value, $minutes, $path, $domain, $secure, $httpOnly);
    }
}
