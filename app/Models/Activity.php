<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model {
    protected $fillable = ['section_id','title','description','date','location','image'];
    protected $casts = ['date' => 'date'];
    public function section() { return $this->belongsTo(Section::class); }
}