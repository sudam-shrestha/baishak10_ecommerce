<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShippingAddressController extends Controller
{
    public function index()
    {
        $addresses = ShippingAddress::where('user_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->latest()
            ->get();

        return view('frontend.shipping-address.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'contact_no' => 'required|string|max:255',
            'full_address' => 'required|string',
            'is_default' => 'nullable|boolean',
        ]);

        // If this is set as default, unset other defaults
        if ($request->has('is_default')) {
            ShippingAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        ShippingAddress::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'contact_no' => $validated['contact_no'],
            'full_address' => $validated['full_address'],
            'is_default' => $request->has('is_default') ? true : false,
        ]);

        return redirect()->route('shipping-address.index')
            ->with('success', 'Shipping address added successfully!');
    }

    public function edit($id)
    {
        $address = ShippingAddress::where('user_id', Auth::id())->findOrFail($id);
        return response()->json($address);
    }

    public function update(Request $request, $id)
    {
        $address = ShippingAddress::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'contact_no' => 'required|string|max:255',
            'full_address' => 'required|string',
            'is_default' => 'nullable|boolean',
        ]);

        // If this is set as default, unset other defaults
        if ($request->has('is_default')) {
            ShippingAddress::where('user_id', Auth::id())
                ->where('id', '!=', $id)
                ->update(['is_default' => false]);
        }

        $address->update([
            'title' => $validated['title'],
            'contact_no' => $validated['contact_no'],
            'full_address' => $validated['full_address'],
            'is_default' => $request->has('is_default') ? true : false,
        ]);

        return redirect()->route('shipping-address.index')
            ->with('success', 'Shipping address updated successfully!');
    }

    public function destroy($id)
    {
        $address = ShippingAddress::where('user_id', Auth::id())->findOrFail($id);

        // If deleting the default address, set another as default
        if ($address->is_default) {
            $newDefault = ShippingAddress::where('user_id', Auth::id())
                ->where('id', '!=', $id)
                ->first();

            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        $address->delete();

        return redirect()->route('shipping-address.index')
            ->with('success', 'Shipping address deleted successfully!');
    }

    public function setDefault($id)
    {
        // Unset all defaults
        ShippingAddress::where('user_id', Auth::id())->update(['is_default' => false]);

        // Set this as default
        $address = ShippingAddress::where('user_id', Auth::id())->findOrFail($id);
        $address->update(['is_default' => true]);

        return redirect()->route('shipping-address.index')
            ->with('success', 'Default shipping address updated!');
    }
}
