<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;

class sessionController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
                $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $users = UserModel::where('email', $request->email)
                    ->where('password', $request->password)
                    ->first();

        if ($users) {
            session([
                'id' => $users->id,
                'nama' => $users->name,
                'role' => $users->role
            ]);

            if ($users->role == 'admin') {
                return redirect('/welcome');
            }

            return redirect('/home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!'
        ]);
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
