<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    function Home11(){
        return Inertia::render('Homepage1');
        
    }
    function profile11(){
            return Inertia::render('Profilepage1');

    }


}
