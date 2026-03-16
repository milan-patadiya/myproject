<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Login;
class LoginController extends Controller
{
 public function login(){
    return view('login');
 }

 public function check(Request $req){
      $user=Login::where('email',$req->email)->first();
      if($user && Hash::check($req->password,$user->password)){
        session(['user_id'=>$user->id]);
        return redirect()->route('data');
      }else{
        return back()->with('error','invalid email or password');
      }




 }
 public function logout(){
    session()->forget('user_id');
    return redirect()->route('login');
 }

}
