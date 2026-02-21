<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index(){
        return view("auth.login");
    }

    public function proses_login(Request $request){
        $request->validate([
            'username'=>'required',
            'password'=>'required'
        ],[
            'username.required'=>'Username wajib diisi',
            'password.required'=>'Password wajib diisi',
        ]);
        $data['username']   = $request->username;
        $data['password']   = $request->password;
        
        if(Auth::attempt($data)){
            if(Auth::user()->role== 'admin'){
                return redirect()->route('edit_jadwalok');
            }elseif(Auth::user()->role== 'perawat'){
                return redirect()->route('edit_jadwalok');
            } 
        }else{
                return redirect()->route('login')->withErrors('Username dan password yang dimasukkan tidak sesuai')->withinput();
            }
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('lihat-jadwalok');
    }
}
