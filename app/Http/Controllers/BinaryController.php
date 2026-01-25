<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BinaryController extends Controller
{
    function FileBinary(){
        $filePath = "uploads/Screenshot.png";
        return response()->file($filePath);
    }

    function DownloadFile(){
        $filePath = "uploads/Screenshot.png";
        return response()->download($filePath);
    }
}
