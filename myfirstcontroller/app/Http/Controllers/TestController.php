<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function msg(){
        $firstname = "CJ Gabrielle";
        $lastname = "Galos";

        return view('cjay', compact('firstname', 'lastname'));
    }
}
