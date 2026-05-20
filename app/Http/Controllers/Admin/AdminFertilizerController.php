<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fertilizer;
use Illuminate\Http\Request;

class AdminFertilizerController extends Controller
{
    public function index(Request $request)
    {
        $query = Fertilizer::orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $fertilizers = $query->paginate(15);

        return view('admin.fertilizers.index', compact('fertilizers'));
    }

    public function create()
    {
        return view('admin.fertilizers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:100',
            'type'               => 'required|in:organic,chemical,bio',
            'nitrogen_pct'       => 'nullable|numeric|min:0|max:100',
            'phosphorus_pct'     => 'nullable|numeric|min:0|max:100',
            'potassium_pct'      => 'nullable|numeric|min:0|max:100',
            'suitable_crops'     => 'nullable|array',
            'suitable_crops.*'   => 'string',
            'application_method' => 'nullable|string|max:255',
            'price_per_kg'       => 'required|numeric|min:0',
            'description'        => 'nullable|string|max:1000',
            'is_available'       => 'nullable|boolean',
        ]);

        Fertilizer::create([
            'name'               => $data['name'],
            'type'               => $data['type'],
            'composition'        => [
                'nitrogen_pct'   => (float) ($data['nitrogen_pct'] ?? 0),
                'phosphorus_pct' => (float) ($data['phosphorus_pct'] ?? 0),
                'potassium_pct'  => (float) ($data['potassium_pct'] ?? 0),
            ],
            'suitable_crops'     => $data['suitable_crops'] ?? ['all crops'],
            'application_method' => $data['application_method'] ?? 'Broadcast',
            'price_per_kg'       => $data['price_per_kg'],
            'description'        => $data['description'] ?? '',
            'is_available'       => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.fertilizers.index')->with('success', 'Fertilizer added successfully.');
    }

    public function edit(string $id)
    {
        $fertilizer = Fertilizer::findOrFail($id);
        return view('admin.fertilizers.edit', compact('fertilizer'));
    }

    public function update(Request $request, string $id)
    {
        $fertilizer = Fertilizer::findOrFail($id);

        $data = $request->validate([
            'name'               => 'required|string|max:100',
            'type'               => 'required|in:organic,chemical,bio',
            'nitrogen_pct'       => 'nullable|numeric|min:0|max:100',
            'phosphorus_pct'     => 'nullable|numeric|min:0|max:100',
            'potassium_pct'      => 'nullable|numeric|min:0|max:100',
            'suitable_crops'     => 'nullable|array',
            'application_method' => 'nullable|string|max:255',
            'price_per_kg'       => 'required|numeric|min:0',
            'description'        => 'nullable|string|max:1000',
            'is_available'       => 'nullable|boolean',
        ]);

        $fertilizer->update([
            'name'               => $data['name'],
            'type'               => $data['type'],
            'composition'        => [
                'nitrogen_pct'   => (float) ($data['nitrogen_pct'] ?? 0),
                'phosphorus_pct' => (float) ($data['phosphorus_pct'] ?? 0),
                'potassium_pct'  => (float) ($data['potassium_pct'] ?? 0),
            ],
            'suitable_crops'     => $data['suitable_crops'] ?? ['all crops'],
            'application_method' => $data['application_method'] ?? 'Broadcast',
            'price_per_kg'       => $data['price_per_kg'],
            'description'        => $data['description'] ?? '',
            'is_available'       => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.fertilizers.index')->with('success', 'Fertilizer updated.');
    }

    public function destroy(string $id)
    {
        Fertilizer::findOrFail($id)->delete();
        return redirect()->route('admin.fertilizers.index')->with('success', 'Fertilizer deleted.');
    }
}
