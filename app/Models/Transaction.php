<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $fillable = [
        'st_id', 'st_roll','sem_id' ,'f_id','tr_payble', 'tr_description', 'tr_status','created_by', 'updated_by',
    ];
    public function student(){
        return $this->belongsTo(Student::class, 'st_id');
    }
    public function fee(){
        return $this->belongsTo(Fee::class, 'f_id');
    }
    public function semester(){
        return $this->belongsTo(Semester::class, 'sem_id');
    }
}