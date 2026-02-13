<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Offer extends Model
{
     protected $fillable = ['amount', 'accepted_at', 'rejected_at', 'listing_id', 'user_id'];

public function listing()
{
    return $this->belongsTo(Listing::class,'listing_id');
}

public function bidder()
{
     return $this->belongsTo(User::class, 'user_id');
}



public function scopeByMe(Builder $query)
{
 return $query->where('user_id','=', auth()?->id());
}

public function scopeExcept(Builder $query, Offer $offer)
{
    return $query->where('id','!=',$offer->id);
}
}
