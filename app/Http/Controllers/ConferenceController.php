<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    public function index() {
        $conferences = Conference::all();
        return view('conferences.list', compact('conferences'));
    }

    public function store(ConferenceRequest $request)
    {
        $data = $request->validated();

        $data->user_id = auth()->id();

        $conference = Conference::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'location' => $data['location'],
            'start_time' => $data['start_date'] . ' ' . $data['start_time'],
            'end_time' => $data['end_date'] . ' ' . $data['end_time'],
            'user_id' => auth()->id()
        ]);

        return redirect('/conferences/' . $conference->id);
    }

    public function show($id) {
        $conference = Conference::findOrFail($id);
        return view('conferences.conference', compact('conference'));
    }
}

