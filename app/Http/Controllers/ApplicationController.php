<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create() {
        $courses=Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(ApplicationRequest $request) {
        $data=$request->validated();
        Application::create([
            'user_id'=>Auth::id(),
            'course_id'=> $data['course_id'],
            'start_date'=> $data['start_date'],
            'payment_method'=> $data['payment_method'],
            'status'=> 'new',
        ]);
        return redirect()->route('dashboard')->with('success','Заявка успешно отправлена на согласование!');
    }
    
    
}
