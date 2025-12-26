<?php

namespace App\Http\Controllers\Admin;

use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\PropertyImage;
use App\Http\Controllers\Controller;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::with('images')->latest()->paginate(10);


        return view('admin.properties.index',compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.properties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required',
            'price' => 'required',
            'location' => 'required',
            'city' => 'required',
            'property_type' => 'required',
            'size' => 'required',
            'image.*' => 'image|mimes:jpg,png,jpeg,webp|max:2048'
        ]);

          $property = Property::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'city' => $request->city,
            'property_type' => $request->property_type,
            'size' => $request->size,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'status' => 'available',
            'created_by' => auth()->id(),
        ]);

        if($request->hasFile('image')) {
            foreach($request->file('image') as $img) {
                $path = $img->store('properties', 'public');

                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
        ->with('success','Property added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
         return view('admin.properties.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'location' => 'required',
            'city' => 'required',
            'property_type' => 'required',
            'size' => 'required',
        ]);

         $property->update($request->only([
            'title','description','price','location','city',
            'property_type','size','bedrooms','bathrooms'
        ]));

        if($request->hasFile('image')) {
            foreach($request->file('image') as $img) {
                $path = $img->store('properties', 'public');

                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('admin.properties.index')->with('success','Property updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $property = Property::findOrFail($id);

        foreach ($property->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $property->delete();

        return redirect()->route('admin.properties.index')->with('success','Property deleted!');
    }
}
