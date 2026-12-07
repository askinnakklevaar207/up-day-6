<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showRegister() {
        return view("auth.register");
    }

    public function showLogin() {
        return view("auth.login");
    }

    public function register(AuthRequest $request){
        $data=$request->validated();
        User::create([
            'login'=>$data['login'],
            'fio'=> $data['fio'],
            'email'=>$data['email'],
            'phone'=> $data['phone'],
            'password'=> $data['password'],
        ]);
        return redirect()->route('login')->with('success','Регистрация прошла успешно!');
    }

    public function login(LoginRequest $request){
        $data=$request->validated();
        if(Auth::attempt(['login'=> $data['login'],'password'=> $data['password']], true)){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }
        return back()->withErrors(['login'=> 'Неверный логин или пароль']);
    }
    
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    
}
