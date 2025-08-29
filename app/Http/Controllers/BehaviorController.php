<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BehaviorIncident;

class BehaviorController extends Controller
{
    public function index(Request $request)
    {
        $grade = $request->query('grade');
        $section = $request->query('section');

        $query = BehaviorIncident::with('student')->orderBy('date','desc');
        if ($grade) $query->whereHas('student', fn($q) => $q->where('grade_id',$grade)->orWhere('grade',$grade));
        if ($section) $query->whereHas('student', fn($q) => $q->where('section_id',$section)->orWhere('class',$section));

        return response()->json($query->paginate(25));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date'       => 'required|date',
            'category'   => 'required|string|max:100',
            'severity'   => 'required|in:low,medium,high',
            'notes'      => 'nullable|string|max:500',
        ]);

        $incident = BehaviorIncident::create($data);
        return response()->json($incident, 201);
    }
}
