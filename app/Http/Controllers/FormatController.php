<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormatController extends Controller
{
    // function Format(Request $request): string|null|array|bool|int{
    //     $myArray = array(
    //         array(
    //             "name" => "John",
    //             "age" => 30,
    //             "city" => "New York"
    //         ),
    //         array(
    //             "name" => "Jane",
    //             "age" => 25,
    //             "city" => "Los Angeles"
    //         ),
    //         array(
    //             "name" => "Mike",
    //             "age" => 35,
    //             "city" => "Chicago"
    //         )
    //     );
    //     return $myArray;
    // }

    function Response(Request $request): JsonResponse{

        $code = 201;
        $content = array('name' => 'John', 'city' => 'New York');

        return response()->json($content, $code);
    }
}