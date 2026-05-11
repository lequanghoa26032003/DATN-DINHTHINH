<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $table = 'exams';

    protected $fillable = [
        'title',
        'slug',
        'numberOfQuestion',
        'time',
        'startTime',
        'endTime',
        'classify',
        'showResult',
        'lesson_id',
        'numberOfExam'
    ];

    protected $casts = [
        'classify' => 'array',
        'startTime' => 'datetime',
        'endTime' => 'datetime',
        'showResult' => 'boolean'
   ];

   protected $hidden = ['created_at', 'updated_at'];

   
    public function lesson(){
        return $this->belongsTo(Lesson::class);
    }

    public function histories(){
        return $this->hasMany(History::class);
    }

    public function questions(){
        return $this->hasMany(Question::class);
    }

}
