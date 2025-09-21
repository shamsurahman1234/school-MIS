<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';
    protected $fillable = ['name','code'];

    public function students() {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function exams() {
        return $this->hasMany(Exam::class, 'class_id');
    }
}
