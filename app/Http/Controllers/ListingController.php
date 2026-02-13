<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class ListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'priceFrom', 'priceTo', 'beds', 'baths', 'areaFrom', 'areaTo'
        ]);

        $listings = Listing::query()
        ->filter($filters)
        ->withoutSold()
        ->latest()
        ->paginate(7)
        ->withQueryString();

    return inertia('Listing/Index', [
        'filters' => $filters,
        'listings' => $listings,
    ]);
    }



    /**
     * Display the specified resource.
     */
    public function show(Listing $listing)
    {
        Gate::authorize('view', $listing);
          $offer = !Auth::user() ?
            null : $listing->offers()->byMe()->first();

        $listing->load('images');
        return inertia('Listing/Show', [
            'listing' => $listing,
            'offerMade'=> $offer
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing)
    {
        Gate::authorize('delete', $listing);
        $listing->delete();
        return redirect()->back()
        ->with('success', 'Listing was deleted!');
    }




}
