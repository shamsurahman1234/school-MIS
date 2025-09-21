<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['name','class_id','start_date','end_date'];

    public function class() {
        return $this->belongsTo(SchoolClass::class,'class_id');
    }

    public function results() {
        return $this->hasMany(ExamResult::class);
    }
}

