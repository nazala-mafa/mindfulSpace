<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    public function index()
    {
        return view('journal.index');
    }

    public function store(Request $request)
    {
        return back()->with('message', 'Journal entry saved (placeholder).');
    }

    public function history()
    {
        return view('journal.history');
    }
}
