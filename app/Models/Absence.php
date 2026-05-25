<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model {
    protected $fillable = ['student_id','date','subject','type','reason'];
    protected $casts = ['date' => 'date'];
    public function student() { return $this->belongsTo(Student::class); }
}