<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller {
    public function index(Request $r){
        $q = Attendance::with('student');
        if($r->filled('date')) $q->whereDate('date', $r->date);
        if($r->filled('type')) $q->where('type', $r->type);
        if($r->filled('grade')) $q->whereHas('student', fn($s)=>$s->where('grade',(int)$r->grade));
        if($r->filled('division')) $q->whereHas('student', fn($s)=>$s->where('division',(int)$r->division));
        return $q->latest()->get();
    }

    public function store(Request $r){
        $data = $r->validate([
            'student_id'=>'required|exists:students,id',
            'type'=>'required|in:absence,late',
            'date'=>'required|date',
            'time'=>'nullable',
            'note'=>'nullable|string'
        ]);
        return Attendance::create($data);
    }
}
