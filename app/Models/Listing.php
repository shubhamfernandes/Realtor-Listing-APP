<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = ['beds','baths','area','city','code','street','street_nr','price'] ;

      protected $sortable = [
        'price', 'created_at'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class,'by_user_id');
    }

    public function images()
    {
        return $this->hasMany(ListingImage::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class,'listing_id');
    }

    public function scopeFilter($query, array $filters)
{
    return $query
        ->when($filters['priceFrom'] ?? null, fn($q, $v) => $q->where('price', '>=', $v))
        ->when($filters['priceTo'] ?? null, fn($q, $v) => $q->where('price', '<=', $v))
        ->when($filters['beds'] ?? null, function ($q, $v) {
            if ($v === '6+') {
                $q->where('beds', '>=', 6);
            } else {
                $q->where('beds', $v);
            }
        })
        ->when($filters['baths'] ?? null, function ($q, $v) {
            if ($v === '6+') {
                $q->where('baths', '>=', 6);
            } else {
                $q->where('baths', $v);
            }
        })
        ->when($filters['areaFrom'] ?? null, fn($q, $v) => $q->where('area', '>=', $v))
        ->when($filters['areaTo'] ?? null, fn($q, $v) => $q->where('area', '<=', $v))
        ->when($filters['deleted'] ?? false,fn ($q, $v) => $q->withTrashed())
         ->when($filters['by'] ?? false,fn ($q, $v) =>!in_array($v, $this->sortable)
                ? $q : $q->orderBy($v, $filters['order'] ?? 'desc'));
}

public function scopeWithoutSold(Builder $query)
{
    // return $query->doesntHave('offers') // no offers
    //     ->orWhereHas('offers', function($query) {
    //         $query->whereNotNull('accepted_at')
    //               ->whereNotNull('rejected_at');
    //     });

     return $query->whereNull('sold_at');
}
}
