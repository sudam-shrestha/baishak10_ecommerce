<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\DokanRequestNotification;
use App\Models\Dokan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::with(['dokan', 'varients'])->latest()->limit(8)->get();
        return view('frontend.home', compact('products'));
    }

    public function products()
    {
        $products = Product::with(['dokan', 'varients'])->latest()->get();
        return view('frontend.product.index', compact('products'));
    }

    public function product($id)
    {
        $product = Product::with(['dokan', 'varients'])->find($id);
        return view('frontend.product.show', compact('product'));
    }

    public function dokan_registration()
    {
        return view('frontend.dokan');
    }


    public function dokan_registration_submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:dokans,email',
            'company_name' => 'required|string|max:255',
            'reg_no' => 'required|string|max:255|unique:dokans,reg_no',
            'contact_no' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terms' => 'required|accepted',
        ]);

        // // Handle logo upload
        // $file = $request->logo;
        // if ($file) {
        //     $file_name = time().".".$file->getClientOriginalExtension();
        //     $file->move('storage', $file_name);
        //     $validated['logo'] = $file_name;
        // }

        // // Create dokan with pending status
        // Dokan::create([
        //     'name' => $validated['name'],
        //     'email' => $validated['email'],
        //     'company_name' => $validated['company_name'],
        //     'reg_no' => $validated['reg_no'],
        //     'logo' => $validated['logo'],
        //     'contact_no' => $validated['contact_no'],
        // ]);

        $dokan = new Dokan();
        $dokan->name = $request->name;
        $dokan->email = $request->email;
        $dokan->company_name = $request->company_name;
        $dokan->reg_no = $request->reg_no;
        $dokan->contact_no = $request->contact_no;
        $file = $request->file('logo');
        if ($file) {
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $file->move('storage', $file_name);
            $dokan->logo = $file_name;
        }
        $dokan->save();
        Mail::to("sudamshrestha2144@gmail.com")->send(new DokanRequestNotification($dokan));
        return redirect()->route('dokan_registration')->with('success', 'Application submitted successfully! Our team will review your application within 48 hours. You will receive an email with login credentials once approved.');
    }
}
