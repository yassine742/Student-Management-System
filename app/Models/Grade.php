<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model {
    protected $fillable = ['student_id','subject','grade','semester','year','notes'];
    public function student() { return $this->belongsTo(Student::class); }
}