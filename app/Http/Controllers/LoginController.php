<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\logo;
use App\Models\contant;
use App\Models\navbar;
use App\Models\titles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $navbar=navbar::all();
        $titles=titles::all();
        $logo=logo::find(1);
        $contant=contant::find(1);
        return view('login',compact('navbar','titles','logo','contant'));
    }
    /**
     * Login Account
     */
    public function loginCheck(Request $request){

        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:8',
        ]);
      

        $user=User::where('email',$request->email)->first();
        if ($user && Hash::check($request->password,$user->password)) {
           if ($user->name == 'Muneeb') {
            Auth::guard('admin')->login($user);
            return redirect()->route('admin.dashboard');
           } else {
            Auth::login($user);
            return redirect('/')->with('success','Your account is login.');
           }
        }

        return redirect('account/login')->withErrors(['email'=>'Password Do not match.']);

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'firstname'=>'required|string|min:1',
            'lastname'=>'required|string|min:1',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:8|'
        ]);

        $store=new User;
        $store->name=$request->firstname .' '. $request->lastname;
        $store->password=$request->password;
        $store->email=$request->email;
        $store->save();
        Auth::login($store);

        return redirect('/');
    }

    public function AuthLogout(){
        Auth::logout();
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
