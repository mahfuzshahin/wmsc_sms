<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationResponse extends Model
{
    use HasFactory;
    protected $fillable = ['enroll_id', 'evaluation_id', 'rating_type_id', 'offer_id', 'st_roll', 'created_by', 'updated_by'];
}