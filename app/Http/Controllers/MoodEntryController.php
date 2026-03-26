<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMoodEntryRequest;
use Illuminate\Support\Facades\Auth;

class MoodEntryController extends Controller
{
    public function store(StoreMoodEntryRequest $request)
    {
        Auth::user()->moodEntries()->create($request->validated());

        return back()->with('message', 'Mood logged successfully.');
    }
}
