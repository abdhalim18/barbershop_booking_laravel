<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Barber;

class FrontendController extends Controller
{
    public function index()
    {
        // Get only featured or top 2 barbers/services for the homepage if we wanted, 
        // but let's just pass everything or just leave it empty if home is purely a landing page.
        return view('frontend.home');
    }

    public function about()
    {
        $barbers = Barber::all();
        return view('frontend.about', compact('barbers'));
    }

    public function services()
    {
        $services = Service::all();
        return view('frontend.services', compact('services'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}
