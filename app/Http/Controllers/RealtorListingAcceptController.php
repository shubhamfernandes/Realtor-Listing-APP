<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Gate;
use Illuminate\Http\Request;

class RealtorListingAcceptController extends Controller
{
    public function __invoke(Offer $offer){

        $listing = $offer->listing;
        Gate::authorize("update", $listing);
        //Accept
         $offer->update(['accepted_at' => now()]);

         $listing->sold_at = now();  // Set the sold_at field to the current time
          $listing->save();

         //reject
         $listing->offers()->except($offer)
            ->update(['rejected_at' => now()]);

              return redirect()->back()
            ->with(
                'success',
                "Offer #{$offer->id} accepted, other offers rejected"
            );
    }
}
