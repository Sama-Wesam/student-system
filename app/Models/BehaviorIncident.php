
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BehaviorIncident extends Model
{
    use HasFactory;
    protected $fillable = ['student_id','date','category','severity','notes'];
    protected $casts = ['date' => 'datetime'];
    public function student(){ return $this->belongsTo(Student::class); }
}
