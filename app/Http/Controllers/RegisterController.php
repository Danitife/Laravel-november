<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    //
    public function index()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        Log::info('RegisterController@store called with request: ', $request->all());
        Log::info('Request data: ', $request->all());
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|',
        ]);

        Log::info('Validated data: ', $validatedData);

        // Create a new user
        // $user = new \App\Models\User();
        $user = new User();
        $user->first_name = $validatedData['first_name'];
        $user->last_name = $validatedData['last_name'];
        $user->email = $validatedData['email'];
        // $user->password = bcrypt($validatedData['password']);
        $user->password = hash('sha256', $validatedData['password']);
        $user->save();

        // Redirect to the login or any other page
        return redirect('/login')->with('success', 'Registration successful!');
    }
}
