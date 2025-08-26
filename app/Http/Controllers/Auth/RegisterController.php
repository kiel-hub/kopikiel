<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    public function form()
    {
        return view('auth.register',[
            'title'=>'Register'
        ]);
        
    }

    public function store(Request $request){
        $validatedData = $request->validate(User::$rules);

        User::create($validatedData);

        return redirect()->route('auth.login')->with('success','Account registered successfully, Please Login!');
    }
}
