<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;

class ViolationController extends Controller {
    public function index(Request $r){
        $q = Violation::with('student');
        if($r->filled('date')) $q->whereDate('date',$r->date);
        if($r->filled('grade')) $q->whereHas('student', fn($s)=>$s->where('grade',(int)$r->grade));
        if($r->filled('division')) $q->whereHas('student', fn($s)=>$s->where('division',(int)$r->division));
        return $q->latest()->get();
    }

    public function store(Request $r){
        $data = $r->validate([
            'student_id'=>'required|exists:students,id',
            'type'=>'required|string',
            'note'=>'nullable|string',
            'date'=>'required|date'
        ]);
        return Violation::create($data);
    }
}
