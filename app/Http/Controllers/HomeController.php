<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->status === 'pending_setup') {
            return redirect()->route('company-setup');
        }

        if (auth()->user()->role === 'system_admin') {
            return redirect()->route('system-admin.dashboard');
        } elseif (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return view('home');
    }
}
