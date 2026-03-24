<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(){
        return view('home');
    }

    public function trains(){
        $trains = Train::orderby('start_date', 'desc')->get();
    
        return view('trains', compact('trains'));
    }
}

