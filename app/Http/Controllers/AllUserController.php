<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AllUserController extends Controller
{
    //
    public function index(){
        $data = [
            'users' => [
                ['id' => 1, 'name' => 'John Doe', 'email' => 'daniel@gmail.com'],
                ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@gmail.com'],
                ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@gmail.com']
            ]
        ];

        return view('all-users', $data);
    }
}
