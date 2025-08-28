<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable = [
        'c_no', 'syl_id', 'c_title', 'c_credit', 'c_desc', 'c_status','created_by', 'updated_by',
    ];
    public function syllabus(){
        return $this->belongsTo(Syllabus::class, 'syl_id');
    }
}
