<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enroll extends Model
{
    use HasFactory;
    protected $fillable = [
        'st_id','st_roll','o_id','t_id','tr_id','marks_incourse','marks_mid',
        'class_test','attendance','quiz', 'assignment','presentation',
        'present_status','marks_final','marks_total','grade_point','grade_letter','en_status','created_by', 'updated_by',
    ];
    public function offer(){
        return $this->belongsTo(Offer::class, 'o_id');
    }
    public function teacher(){
        return $this->belongsTo(Teacher::class, 't_id');
    }
    public function student(){
        return $this->belongsTo(Student::class, 'st_id');
    }
}