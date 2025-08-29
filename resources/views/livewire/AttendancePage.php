<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\{AttendanceEvent, Student};

class AttendancePage extends Component
{
    use WithPagination;

    public string $type='tardy';
    public string $date;
    public string $notes='';
    public ?int $student_id=null;
    public string $search='';

    public function mount(){ $this->date = now()->format('Y-m-d\TH:i'); }

    public function save(){
        $data=$this->validate([
            'student_id'=>'required|exists:students,id',
            'type'=>'required|in:tardy,absence',
            'date'=>'required|date',
            'notes'=>'nullable|string|max:500'
        ]);
        AttendanceEvent::create($data);
        $this->reset(['notes','search']); $this->date=now()->format('Y-m-d\TH:i');
        session()->flash('ok','تم الحفظ');
    }

    public function render(){
        $students=Student::when($this->search,fn($q)=>$q->where('name','like',"%$this->search%")->orWhere('full_name','like',"%$this->search%"))
          ->orderBy('name')->limit(10)->get();
        $rows=AttendanceEvent::with('student')->latest()->paginate(15);
        return view('livewire.attendance-page',compact('students','rows'))->extends('layouts.app')->section('content');
    }
}
