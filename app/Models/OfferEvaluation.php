<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferEvaluation extends Model
{
    use HasFactory;
    protected $fillable = ['evaluation_id', 'rating_type_id', 'offer_id', 'rating_count', 'created_by', 'updated_by'];

    public function offer(){
        return $this->belongsTo(Offer::class, 'offer_id');
    }
}