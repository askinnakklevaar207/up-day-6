<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class HomeController extends Controller
{
    public function index() {
        $courses=Course::all();
        return view("home.index",compact("courses"));
    }

    public function course() {
        $course=Course::all();
        return view("home.courses",compact("courses"));
    }
    
    public function about() {
        return view("home.about");
    }
    
}
