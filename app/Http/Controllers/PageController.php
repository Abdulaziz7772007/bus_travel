<?php

namespace App\Http\Controllers;



use App\Models\Bus;
use App\Models\Discover;
use App\Models\Journey;

class PageController extends Controller
{
    public function main()
    {
        $buses = Bus::all();
        $journeys = Journey::all();
        $discovers = Discover::all();
        return view('main', compact('buses', 'journeys', 'discovers'));
    }
    public function admin()
    {
        return view('admin');
    }
    public function login()
    {
        return view('login');
    }
}
