<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index()
    {
        return view('assessments.index');
    }

    public function take()
    {
        return view('assessments.take');
    }

    public function store(Request $request)
    {
        return back()->with('message', 'Assessment submitted (placeholder).');
    }
}
