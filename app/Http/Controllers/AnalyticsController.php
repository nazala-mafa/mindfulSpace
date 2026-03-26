<?php

namespace App\Http\Controllers;

class AnalyticsController extends Controller
{
    public function index()
    {
        return view('analytics.index');
    }

    public function history()
    {
        return view('analytics.history');
    }

    public function show($id)
    {
        return view('analytics.show');
    }
}
