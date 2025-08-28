<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'desig','initial', 'gender', 'mobile', 'status','created_by', 'updated_by',
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function designation(){
        return $this->belongsTo(Designation::class, 'desig');
    }
}