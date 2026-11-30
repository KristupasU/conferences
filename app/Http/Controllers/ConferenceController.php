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

    public function show($id) {
        $conference = Conference::findOrFail($id);
        return view('conferences.conference', compact('conference'));
    }
}
