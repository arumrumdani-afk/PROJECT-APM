<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\auth;
use Illuminate\Http\Request;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view('Pages.admin.loginadmin');
    }

    // Authentication Admin
    public function authadmin(Request $request)
    {
        $dataValidasi = $request->validate([
                'email'         => 'required',
                'password'      => 'required'
        ]);
        if(auth::attempt(['email'=>$request->email,'password'=>$request->password])){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        } else {
            return redirect('/loginadmin');
        }    
    }
    public function signoutadmin(Request $request)
    {
        auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/loginadmin');
    }
}
