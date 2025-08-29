<?php
namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use App\Models\{Grade, Student};

class NotificationsPage extends Component
{
    public string $message='';
    public string $scope='all'; // all | grade | section | student
    public ?string $grade=null;    // "الأول الابتدائي" …الخ
    public ?string $section=null;  // "شعبة 1/2"
    public ?int $student_id=null;
    public array $last=[];

    public function send(){
        $q=Student::query()->whereNotNull('phone');
        if($this->scope==='grade'   && $this->grade)   $q->where('grade',$this->grade);
        if($this->scope==='section' && $this->section) $q->where('class',$this->section);
        if($this->scope==='student' && $this->student_id) $q->where('id',$this->student_id);

        $phones=$q->pluck('phone')->toArray();
        $sent=0; $url=env('SMS_API_URL'); $key=env('SMS_API_KEY');

        foreach($phones as $to){
            if($url){
                try{
                    $res=Http::withHeaders(['Authorization'=>'Bearer '.($key??'')])
                        ->post(rtrim($url,'/').'/send-sms',['to'=>$to,'message'=>$this->message]);
                    if($res->successful()) $sent++;
                }catch(\Throwable $e){}
            } else { $sent++; } // محاكاة بدون مزود
        }
        $this->last=['requested'=>count($phones),'sent'=>$sent];
        session()->flash('ok','تم الإرسال');
    }

    public function render(){
        return view('livewire.notifications-page',[
            'grades'=>Grade::pluck('name')->toArray(),
            'sections'=>['شعبة 1','شعبة 2'],
        ])->extends('layouts.app')->section('content');
    }
}
