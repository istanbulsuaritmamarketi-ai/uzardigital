<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $regions = Region::orderBy('name')->get();

        return view('admin.regions.index', compact('regions'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:regions']);
        Region::create(['name' => $request->name, 'is_active' => true]);

        return redirect()->route('admin.regions.index')->with('success', 'Bölge eklendi.');
    }

    public function update(Request $request, Region $region)
    {
        $region->update(['is_active' => $request->has('is_active')]);

        return redirect()->route('admin.regions.index')->with('success', 'Bölge durumu güncellendi.');
    }

    public function destroy(Region $region)
    {
        $region->delete();

        return redirect()->route('admin.regions.index')->with('success', 'Bölge silindi.');
    }
}
