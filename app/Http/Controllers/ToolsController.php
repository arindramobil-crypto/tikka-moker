<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ToolsController extends Controller
{
    /**
     * Display the public Pojok Edu & Mini Tools AI page (no login required).
     */
    public function index(): View
    {
        return view('public.tools.index');
    }

    /**
     * Display PicoSim Lab (lab.tikka-moker.org) embedded inside the portal.
     */
    public function lab(): View
    {
        return view('public.tools.lab');
    }
}
