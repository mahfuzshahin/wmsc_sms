<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;
    protected $fillable = [
        'sem_name','sem_year','batch','sem_start','sem_end','sem_status','created_by', 'updated_by',
    ];
}
