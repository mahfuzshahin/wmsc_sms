<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DegreeAwardee extends Model
{
    use HasFactory;
    protected $fillable = [
        'st_id', 'st_roll', 'completed_semester', 'cgpa', 'created_by', 'updated_by',
    ];
}