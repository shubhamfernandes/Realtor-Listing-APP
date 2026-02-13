<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Notifications\OfferMade;
use Gate;
use Illuminate\Http\Request;

class ListingOfferController extends Controller
{
    public function store(Listing $listing, Request $request)
    {
        Gate::authorize("view", $listing);
          $validated = $request->validate([
        'amount' => ['required', 'numeric', 'min:1'],
          ]);


            $offer= $listing->offers()->create([
            'amount' => $validated['amount'],
            'user_id' => auth()->id(),
             ]);

             //we created $offer in the constructor class in OfferMade
             $listing->owner->notify(new OfferMade($offer));

             return redirect()->back()->with('success', 'Offer submitted!');
    }
}
