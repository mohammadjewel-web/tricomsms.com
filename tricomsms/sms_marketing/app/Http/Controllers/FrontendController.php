<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceTwo;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        return view('frontend.home.home',[
            'services' => Service::where('status', 1)->take(4)->get(),
            'servicestwo' => ServiceTwo::where('status', 1)->take(4)->get(),
            'single' => Service::all(),


        ]);
    }
    public function servicehome($id)
    {
        return view('frontend.home.home',[
            'services' => Service::all(),
            'single' => Service::find($id)

        ]);
    }
}
