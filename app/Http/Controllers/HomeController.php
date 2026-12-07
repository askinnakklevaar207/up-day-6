<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class HomeController extends Controller
{
    public function index() {
        $course=Course::all();
        return view("home.index",compact("course"));
    }

    public function course() {
        $course=Course::all();
        return view("home.courses",compact("courses"));
    }
    
    public function about() {
        return view("home.about");
    }
    
}
