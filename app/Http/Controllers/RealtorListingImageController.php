<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RealtorListingImageController extends Controller
{
    public function create(Listing $listing)
    {
        $listing->load(['images']);
        return inertia(
            'Realtor/ListingImage/Create',['listing'=>$listing]
        );
    }

    public function store(Listing $listing, Request $request)
{
    // ✅ Validate input
    $request->validate([
        'files.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // adjust rules as needed
    ], [
    'files.*.image' => 'Each uploaded file must be a valid image.',
    'files.*.mimes' => 'Only jpeg, png, jpg, gif, or webp images are allowed.',
    'files.*.max'   => 'Each image must not be larger than 2MB.',
]);

    // ✅ Check and loop through files
    if ($request->hasFile('files')) {
        foreach ($request->file('files') as $file) {
            $path = $file->store('images', 'public');

            $listing->images()->create([
                'filename' => $path,
                    ]);
        }
    }

    return redirect()->back()->with('success', 'Images uploaded successfully.');

}

    public function destroy($listing, ListingImage $image)
    {
        //$image->filename name of the field in the table
        Storage::disk('public')->delete($image->filename);

        //delete the modal,removes the record from the DB
        $image->delete();

        return redirect()->back()->with('success','Image was deleted!');
    }
}
