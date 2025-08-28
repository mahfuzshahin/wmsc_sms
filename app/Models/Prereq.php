<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prereq extends Model
{
    use HasFactory;
    protected $table = 'prereqs';
    protected $fillable = [
        'c_id','pre_c_id','created_by', 'updated_by',
    ];

    public function course(){
        return $this->belongsTo(Course::class, 'pre_c_id');
    }

}