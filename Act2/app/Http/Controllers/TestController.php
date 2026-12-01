<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index() {
        return view('home');

    }
    public functiion about() {
        return view('about');
    }
    public function contact() {
        return view('contact');

    }
    public functiion login() {
        return view('login');
    }
}
