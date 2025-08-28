<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;
    protected $fillable = ['semester_id', 'question', 'status','created_by', 'updated_by'];
    public function semester(){
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}