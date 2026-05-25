<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model {
    protected $fillable = [
        'user_id','section_id','student_code','first_name','last_name',
        'cin','birth_date','phone','address','photo','gender','status'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function section() { return $this->belongsTo(Section::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function absences() { return $this->hasMany(Absence::class); }

    public function getFullNameAttribute() {
        return $this->first_name . ' ' . $this->last_name;
    }
    public function getAverageGradeAttribute() {
        return $this->grades()->avg('grade') ?? 0;
    }
    public function getTotalAbsencesAttribute() {
        return $this->absences()->count();
    }
}