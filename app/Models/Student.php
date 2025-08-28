<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'hall_id', 'st_roll','reg_no', 'sem_id', 'st_gender', 'father_name', 'mother_name', 'st_mobile', 'st_txn','cgpa','completed_semester',	'st_status','created_by', 'updated_by',
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function semester(){
        return $this->belongsTo(Semester::class, 'sem_id');
    }
    public function semester_completion(){
        return $this->belongsTo(Semester::class, 'completed_semester');
    }
    public function hall(){
        return $this->belongsTo(Hall::class, 'hall_id');
    }

}