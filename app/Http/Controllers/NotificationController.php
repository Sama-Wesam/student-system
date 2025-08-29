<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller {
    public function send(Request $r){
        $payload = $r->validate([
            'type'=>'required|string',           // absence | late | broadcast
            'message'=>'required|string',
            'student_ids'=>'array'               // broadcast
        ]);
        return ['status'=>'queued','payload'=>$payload]; // استجابة تجريبية
    }
}
