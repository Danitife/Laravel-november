<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        
        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'daniel@gmail.com'],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@gmail.com'],
            ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@gmail.com']
        ];
        return view('dashboard', [
            'username' => 'Daniel',
            'email' => 'daniel@gmail.com',
            'users' => $users,
            'role' => 'Adminn'
        ]);
    }
}
