<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    use HasFactory;
    protected $table = 'fees';
    protected $fillable = ['f_title', 'f_amount', 'f_paytime', 'f_status','created_by', 'updated_by',];
}
