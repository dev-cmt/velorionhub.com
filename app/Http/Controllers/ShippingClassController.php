<?php

namespace App\Http\Controllers;

use App\Models\ShippingClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShippingClassController extends Controller
{
    public function index()
    {
        $shippingClasses = ShippingClass::latest()->paginate(10);

        return view('backend.inventory.shipping-classes.index', compact('shippingClasses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shipping_classes,name'],
            'description' => ['nullable', 'string'],
            'inside_rate' => ['required', 'numeric', 'min:0'],
            'outside_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'boolean'],
        ]);

        ShippingClass::create($validated);

        return redirect()->route('shipping-classes.index')->with('success', 'Shipping class created successfully.');
    }

    public function update(Request $request, ShippingClass $shippingClass)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('shipping_classes', 'name')->ignore($shippingClass->id)],
            'description' => ['nullable', 'string'],
            'inside_rate' => ['required', 'numeric', 'min:0'],
            'outside_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'boolean'],
        ]);

        $shippingClass->update($validated);

        return redirect()->route('shipping-classes.index')->with('success', 'Shipping class updated successfully.');
    }

    public function destroy(ShippingClass $shippingClass)
    {
        if ($shippingClass->products()->exists()) {
            return redirect()->route('shipping-classes.index')->with('error', 'This shipping class is assigned to products and cannot be deleted.');
        }

        $shippingClass->delete();

        return redirect()->route('shipping-classes.index')->with('success', 'Shipping class deleted successfully.');
    }
}
