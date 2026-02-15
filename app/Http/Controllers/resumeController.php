<?php

namespace App\Http\Controllers;
use App\Models\ResumeDownload;

use Illuminate\Http\Request;

class resumeController extends Controller
{
    function download(){
        $record = ResumeDownload::first();
        if(!$record){
            $record = ResumeDownload::create(['count'=> 0]);
        }
        $record -> increment('count');
        $filePath= public_path('cv/shivam-resume.pdf');
        return response()->download(($filePath));

    }
}
