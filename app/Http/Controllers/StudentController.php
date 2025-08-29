<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller {
    public function index(Request $req){
        $q = Student::query();
        if($req->filled('name')) $q->where('name','like','%'.$req->name.'%');
        if($req->filled('grade')) $q->where('grade',(int)$req->grade);
        if($req->filled('division')) $q->where('division',(int)$req->division);
        if($req->filled('active')) $q->where('active', filter_var($req->active, FILTER_VALIDATE_BOOLEAN));
        return $q->orderBy('grade')->orderBy('division')->orderBy('name')->get();
    }

    public function show($id){ return Student::findOrFail($id); }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required|string',
            'national_id'=>'nullable|string',
            'stage'=>'nullable|string',
            'grade'=>'required|integer|min:1|max:6',
            'division'=>'required|integer|min:1|max:2',
            'phone'=>'nullable|string',
            'whatsapp'=>'nullable|string',
            'active'=>'boolean'
        ]);
        return Student::create($data);
    }

    public function update(Request $r, $id){
        $st = Student::findOrFail($id);
        $st->update($r->only(['name','national_id','stage','grade','division','phone','whatsapp','active']));
        return $st;
    }

    public function destroy($id){
        Student::findOrFail($id)->delete();
        return response()->noContent();
    }
}
