<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request as FacadesRequest;

class AuthController extends Controller
{
     public function ShowLoginForm(){
        return view('Auth.login');
    }
    public function ShowRegisterForm(){
        return view('Auth.register');
    }
    public function StoreUser(Request $request){
        $validated=$request->validate([
    'name' => ['required', 'string', 'max:255'],
    'username' =>['required','string', 'max:255','unique:Users,username'],
    'email' => ['required','unique:Users,email'],
    'password' => ['required','confirmed'],
]);
 $validated['password'] = Hash::make($validated['password']);
$user=User::Create($validated);
Auth::login($user);
 $request->session()->regenerate();
 return redirect()->route('dashboard');

    }
    // public function authenticate(Request $request)
   // {
       // $credentials = $request->validate([
        //    'email' => ['required', 'email'],
       //     'password' => ['required'],
       // ]);
 
        //if (Auth::attempt($credentials)) {
        //    $request->session()->regenerate();
 //
       //     return redirect()->intended('Dashboard');
        //}
 
      //  return back()->withErrors([
      //      'email' => 'The provided credentials do not match our records.',
     //   ])->onlyInput('email');
  //  }
  public function authenticate(Request $request)
{
    $request->validate([
        'login' => 'required',
        'password' => 'required',
    ]);

    $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL)
                    ? 'email'
                    : 'username';

    $credentials = [
        $loginType => $request->login,
        'password' => $request->password,
    ];

    if(Auth::attempt($credentials))
    {
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'login' => 'Invalid credentials'
    ]);
}
    public function index(){
        return view('dashboard');
    }
    public function lougout(Request $request)
{
    Auth::logout();
 
    $request->session()->invalidate();
 
    $request->session()->regenerateToken();
 
    return redirect('/');
}
}
