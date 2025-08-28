<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = [
        'offer_id', 'enroll_id', 'st_roll', 'date', 'status', 'created_by', 'updated_by',
    ];
    public function enroll()
    {
        return $this->belongsTo(Enroll::class, 'enroll_id');
    }
    public function offer()
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }
}