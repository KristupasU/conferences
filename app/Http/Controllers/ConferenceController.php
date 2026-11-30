<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    public function index() {
        $conferences = Conference::all();
        return view('conferences.list', compact('conferences'));
    }

    public function store(Request $request)
    {
        $startTime = $request->start_date . ' ' . $request->start_time;
        $endTime = $request->end_date . ' ' . $request->end_time;

        $conference = Conference::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'user_id' => auth()->id()
        ]);

        return redirect('/conferences/' . $conference->id);
    }

    public function show($id) {
        $conference = Conference::findOrFail($id);
        return view('conferences.conference', compact('conference'));
    }
}

