<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ArchiveController extends Controller {
    public function archive(Request $r, $id){
        $st = Student::findOrFail($id);
        $st->update(['active'=>false]);
        $rec = Archive::create([
            'student_id'=>$st->id,
            'reason'=>$r->input('reason'),
            'archived_at'=>Carbon::now(),
        ]);
        return $rec->load('student');
    }

    public function unarchive($id){
        $st = Student::findOrFail($id);
        $st->update(['active'=>true]);
        return $st;
    }

    public function index(){
        return Archive::with('student')->latest()->get();
    }
}
