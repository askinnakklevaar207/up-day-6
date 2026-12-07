<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use Illuminate\Http\Request;
use App\Models\Application;

class AdminController extends Controller
{
    public function index() {
        $applications=Application::with(['users', 'course'])
        ->latest()
        ->get();
        return view('admin.index',compact('applications'));
    }

    public function updateStatus(ApplicationRequest $request, Application $application){
        $data=$request->validated();
        $application->update(['status'=>$data['status']]);
        return back()->with('success', 'Статус заявки изменён');
    }
    
    
}
