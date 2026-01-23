<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DemoController extends Controller
{
    // function DemoAbout(Request $request){
    //     $name = $request-> input('name');
    //     $age = $request-> input('age');
    //     return "My name is ${name} and my age is ${age}";
    // }

    // *json
    // function DemoAbout(Request $request): array{
    //     return $request -> input();
    // }

    // *header
    // function DemoAbout(Request $request){
    //     $name = $request-> header('name');
    //     $age = $request-> header('age');
    //     return "My name is ${name} and my age is ${age}";
    // }

    // *body, header, json
    // function DemoAbout(Request $request):array{
    //     $pin = $request-> header('pin');
    //     $city = $request-> input('city');
    //     $postcode = $request-> input('postcode');
    //     $name = $request-> route('name');
    //     $age = $request-> route('age');
    //     return array(
    //         "name" => $name,
    //         "age" => $age,
    //         "pin" => $pin,
    //         "city" => $city,
    //         "postcode" => $postcode
    //     );
    // }

    function FromData(Request $request): bool{
        // return $request->input();

        $photoFile = $request->file('photo');
        $photoFile-> storeAs('upload', $photoFile->getClientOriginalName());
        $photoFile-> move(public_path('uploads'), $photoFile->getClientOriginalName());

        return true;

        // $photoFile = $request->file('photo');
        // $FileSize = filesize($photoFile);
        // $FileType = filetype($photoFile);
        // $FileOrginalName = $photoFile->getClientOriginalName();
        // $FileTempName = $photoFile->getFilename();
        // $FileExtension = $photoFile->extension();
        
        // return array(
        //     "File Size" => $FileSize,
        //     "File Type" => $FileType,
        //     "File Orginal Name" => $FileOrginalName,
        //     "File Temp Name" => $FileTempName,
        //     "File Extension" => $FileExtension
        // );
    }

    function IPAddress(Request $request): string{
        return $request->ip();
    }
}