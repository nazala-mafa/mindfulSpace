<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJournalEntryRequest;

class JournalEntryController extends Controller
{
    public function index()
    {
        $recentEntries = auth()->user()->journalEntries()->latest()->take(3)->get();

        return view('journal.index', [
            'recentEntries' => $recentEntries,
        ]);
    }

    public function store(StoreJournalEntryRequest $request)
    {
        auth()->user()->journalEntries()->create($request->validated());

        return redirect()->route('journal.index')->with('success', 'Journal entry saved securely.');
    }

    public function history()
    {
        $entries = auth()->user()->journalEntries()->latest()->paginate(15);

        return view('journal.history', [
            'entries' => $entries,
        ]);
    }
}
