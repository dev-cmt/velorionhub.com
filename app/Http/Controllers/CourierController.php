<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourierController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // Courier CRUD  (system_setting page section)
    // ─────────────────────────────────────────────────────────────

    /**
     * List all couriers (rendered as a partial inside system_setting.blade.php).
     * The full system_setting view fetches couriers via its own controller method,
     * so this index is kept for standalone/AJAX use if needed.
     */
    public function index()
    {
        $couriers = Courier::latest()->get();
        return view('backend.courier_setting', compact('couriers'));
    }

    /** Store a new courier */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Courier::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Courier created successfully.');
    }

    /** Update courier name / slug */
    public function update(Request $request, Courier $courier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $courier->update([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Courier updated successfully.');
    }

    /** Toggle courier active/inactive status (AJAX-friendly) */
    public function toggleStatus(Courier $courier)
    {
        $courier->update(['status' => !$courier->status]);

        if (request()->expectsJson()) {
            return response()->json(['status' => $courier->status]);
        }

        return redirect()->back()->with('success', 'Courier status updated.');
    }

    /** Delete a courier */
    public function destroy(Courier $courier)
    {
        $courier->delete();
        return redirect()->back()->with('success', 'Courier deleted successfully.');
    }
}
