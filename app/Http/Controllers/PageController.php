<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $age = -8;
        $hobbies = ["Football", "Music", "Flirting", "Dancing", "Traveling"];
        return view(
            'home',
            [
                "age" => $age,
                "hobbies" => $hobbies
            ]
        );
    }

    public function contact()
    {
        $email = "daniel@gmail.com";
        return view('contact', ['email' => $email]);
    }
}
