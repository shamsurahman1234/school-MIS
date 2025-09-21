<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['student_number','first_name','last_name','gender','date_of_birth','class_id','email','phone','address'];

    public function class() {
        return $this->belongsTo(SchoolClass::class,'class_id');
    }

    public function attendances() {
        return $this->hasMany(Attendance::class);
    }

    public function examResults() {
        return $this->hasMany(ExamResult::class);
    }
}
