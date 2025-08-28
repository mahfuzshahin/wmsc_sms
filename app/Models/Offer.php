<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'sem_id','c_id','t_id','seat_limit','offer_close_date','incourse_sub','incourse_ap','final_sub','final_ap','grade_sheet','o_day','o_time','section','course_outline','o_status','created_by', 'updated_by',
    ];
    public function semester(){
        return $this->belongsTo(Semester::class, 'sem_id');
    }
    public function course(){
        return $this->belongsTo(Course::class, 'c_id');
    }
    public function teacher(){
        return $this->belongsTo(Teacher::class, 't_id');
    }

}