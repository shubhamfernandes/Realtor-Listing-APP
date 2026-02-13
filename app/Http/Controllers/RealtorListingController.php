<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RealtorListingController extends Controller
{

    // ->withCount('images') we use images because thats the model relationship name
    public function index(Request $request)
    {
        $filters=[
            'deleted'=>$request->boolean('deleted'),
            ...($request->only(['by','order']))
        ];
        return inertia('Realtor/Index',
    [
        'filters'=>$filters,
        'listings' => Auth::user()->listings()
        ->filter($filters)
         ->withCount(['offers', 'images'])
        ->paginate(5)
        ->withQueryString()
    ]);



    }

  public function show(Listing $listing)
{
    return inertia('Realtor/Show', [
        'listing' => $listing
        ->load(['offers','offers.bidder'])
    ]);
}

      /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Listing::class);
        return Inertia('Realtor/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        Gate::authorize('create', Listing::class);
        // Listing::create
        auth()->user()->listings()->create(
            $request->validate([
                'beds' => 'required|integer|min:1|max:20',
                'baths' => 'required|integer|min:1|max:20',
                'area' => 'required|integer|min:15|max:1500',
                'city' => 'required',
                'code' => 'required',
                'street' => 'required',
                'street_nr' => 'required|min:1|max:1000',
                'price' => 'required|integer|min:1|max:20000000',
            ])
        );

        return redirect()->route('realtor.listing.index ')
            ->with('success', 'Listing was created!');

    }

    public function destroy(Listing $listing){

        Gate::authorize('delete', $listing);
         $listing->deleteOrFail();

         return back()->with('success','Listing has been Deleted!');

    }

     public function edit(Listing $listing)
    {
        Gate::authorize('update', $listing);
        return inertia('Realtor/Edit', [
            'listing' => $listing
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing)
    {
        Gate::authorize('update', $listing);
        $listing->update(
            $request->validate([
                'beds' => 'required|integer|min:0|max:20',
                'baths' => 'required|integer|min:0|max:20',
                'area' => 'required|integer|min:15|max:1500',
                'city' => 'required',
                'code' => 'required',
                'street' => 'required',
                'street_nr' => 'required|min:1|max:1000',
                'price' => 'required|integer|min:1|max:20000000',
            ])
        );

        return redirect()->route('realtor.listing.index')
            ->with('success', 'Listing was changed!');
    }

      public function restore(Listing $listing)
    {
        $listing->restore();
        return redirect()->back()
        ->with('success', 'Listing was Restored!');

    }


}
