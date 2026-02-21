<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(){
        return view("admin.admin",[
            'posts'=>User::all(),
        ]);
    }
    //ROLE LOGIN
    public function admin(){
        $user = Auth::user();
        $iduser = $user->id;
        return view("admin.admin",[
            'posts'=>User::all(),
            'userid'=>$iduser,
        ]);
    }
    //FUNCTION UNTUK MASUK KE HALAMAN REGISTER/TAMBAH USER
    public function register(){
        return view('auth.register');
    }
    //FUNCTION UNTUK PROSES REGISTER/MENAMBAHKAN USER
    public function register_proses(Request $request){
        $request->validate([
            'name'=> 'required',
            'username'=>'required|unique:users,username|alpha_dash',
            'password'=>'required|min:3'
        ],[
            'name.required'=>'Nama wajib diisi',
            'username.required'=>'Username wajib diisi',
            'password.required'=>'Password wajib diisi',
        ]);

        $data['name']       = $request->name;
        $data['role']       = $request->role;
        $data['username']   = $request->username;
        $data['password']   = Hash::make($request->password);

        User::create($data);

        return redirect()->route('edit_jadwalok');
    }
    public function ubahdata($id, Request $request){
        $getuser = User::find($id);

        return view('auth.ubahdata',[
            'id' => $id,
            'ubah' => $getuser,
        ]); 

    }
    public function updatedata($id,Request $request)
    {
        $data = $request->all();
        // $data1 = $request->input('DocId');
        unset($data['_token']);
        // unset($data['DocId']);
        User::where('ID', $id)
            // ->where('DocId', $data1)
            ->update($data);

        return redirect()->route('admin');
    }
    public function delete(Request $request,$id){
        $data = User::find($id);

        if($data->delete());

        return redirect()->route('admin');
    }

}
