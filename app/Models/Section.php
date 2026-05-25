<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Section extends Model {
    protected $fillable = ['name', 'slug', 'description', 'image', 'color', 'icon', 'capacity'];

    public function students() { return $this->hasMany(Student::class); }
    public function activities() { return $this->hasMany(Activity::class); }
}