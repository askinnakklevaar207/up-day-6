<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request) {
        $data=$request->validated();
        Review::create([
            "user_id"=>Auth::id(),
            "course_id"=> $data["course_id"],
            "rating"=> $data["rating"],
            "comment"=> $data["comment"],
        ]);
        return back()->with("success","Отзыв оставлен!");
    }
    
}
