<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMoodEntryRequest;
use Illuminate\Support\Facades\Auth;

class MoodEntryController extends Controller
{
    public function store(StoreMoodEntryRequest $request)
    {
        $moodEntry = Auth::user()->moodEntries()
            ->whereDate('created_at', today())
            ->first();

        if ($moodEntry) {
            $moodEntry->update($request->validated());
            $message = 'Mood updated successfully.';
        } else {
            Auth::user()->moodEntries()->create($request->validated());
            $message = 'Mood logged successfully.';
        }

        return back()->with('message', $message);
    }
}
