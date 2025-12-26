<?php

namespace App\Http\Controllers\user;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ViewController extends Controller
{
    Public function index(Request $request){

         $query = Property::where('status','available');

        if($request->filled('search')) {
            $query->where('title','like','%'.$request->search.'%');
        }

        if($request->filled('city')) {
            $query->where('city',$request->city);
        }

        if($request->filled('type')) {
            $query->where('property_type',$request->type);
        }

        if($request->filled('min_price')) {
            $query->where('price','>=',$request->min_price);
        }

        if($request->filled('max_price')) {
            $query->where('price','<=',$request->max_price);
        }

        $properties = $query->latest()->get();

        return view('properties.allprop',compact('properties'));
    }

     public function feature()
    {
        $properties = Property::with('images')->latest()->take(3)->get();


        return view('properties.index',compact('properties'));
    }

     public function show($id)
    {
        $property = Property::with('images')->findOrFail($id);
        return view('properties.show',compact('property'));
    }

        public function inquiry(Request $request, $id )
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'phone'=>'required',
            'message'=>'required'
        ]);

        Inquiry::create([
            'property_id'=>$id,
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'message'=>$request->message,
        ]);

        return back()->with('success','Your inquiry has been sent!');
    }
    
}
