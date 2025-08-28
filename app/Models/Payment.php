<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'tr_id', 'st_id','st_roll', 'received_by', 'pay_amount', 'pay_mode', 'scroll_no', 'pay_date', 'created_by', 'updated_by',
    ];
    public function transaction(){
        return $this->belongsTo(Transaction::class, 'tr_id');
    }
    public function receiver(){
        return $this->belongsTo(User::class, 'received_by');
    }
    public function student(){
        return $this->belongsTo(Student::class, 'st_id');
    }
}