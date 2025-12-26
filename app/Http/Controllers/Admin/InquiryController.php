<?php

namespace App\Http\Controllers\Admin;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InquiryController extends Controller
{
      public function index()
    {
        $inquiries = Inquiry::latest()->with('property')->get();
        return view('admin.inquiries', compact('inquiries'));
    }

    public function destroy($id)
    {
        Inquiry::findOrFail($id)->delete();
        return back()->with('success','Inquiry deleted successfully');
    }

    public function viewData()
    {
       
        $totalProperties = Property::count();
        $totalInquiries = Inquiry::count();
        return view('admin.dashboard', compact('totalProperties','totalInquiries'));
    }
}
