<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timetable;

class TimetableController extends Controller
{
    public function index()
    {


        $timetable = Timetable::all()->groupBy('day');



        return view('timetable.index', compact('timetable'));
    }

    public function store(Request $request)
    {
        Timetable::updateOrCreate(
            ['day' => $request->day, 'time_slot' => $request->time_slot],
            ['subject' => $request->subject]
        );

        return response()->json(['success' => true]);
    }
}
