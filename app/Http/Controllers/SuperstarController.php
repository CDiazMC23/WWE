<?php

namespace App\Http\Controllers;

use App\Models\Superstar;
use App\Models\Brand;
use Illuminate\Http\Request;

class SuperstarController extends Controller
{
    public function index(Request $request)
    {
        $query = Superstar::with('brand');
        
        // Filtrar por marca si se especifica
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand_id', $request->brand);
        }

        // Filtrar por estado
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Búsqueda por nombre
        if ($request->has('search') && $request->search != '') {
            $query->where('ring_name', 'like', '%' . $request->search . '%');
        }

        $superstars = $query->orderBy('ring_name')->paginate(15);
        $brands = Brand::all();

        return view('superstars.index', compact('superstars', 'brands'));
    }

    public function create()
    {
        $brands = Brand::all();
        return view('superstars.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ring_name' => 'required|string|max:255',
            'real_name' => 'nullable|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'height' => 'nullable|integer|min:0',
            'weight' => 'nullable|integer|min:0',
            'finisher' => 'nullable|string|max:255',
            'biography' => 'nullable|string',
            'status' => 'required|in:active,injured,suspended'
        ]);

        Superstar::create($validated);

        return redirect()->route('superstars.index')
            ->with('success', '¡Superstar agregada exitosamente!');
    }

    public function show(Superstar $superstar)
    {
        return view('superstars.show', compact('superstar'));
    }

    public function edit(Superstar $superstar)
    {
        $brands = Brand::all();
        return view('superstars.edit', compact('superstar', 'brands'));
    }

    public function update(Request $request, Superstar $superstar)
    {
        $validated = $request->validate([
            'ring_name' => 'required|string|max:255',
            'real_name' => 'nullable|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'height' => 'nullable|integer|min:0',
            'weight' => 'nullable|integer|min:0',
            'finisher' => 'nullable|string|max:255',
            'biography' => 'nullable|string',
            'status' => 'required|in:active,injured,suspended'
        ]);

        $superstar->update($validated);

        return redirect()->route('superstars.index')
            ->with('success', '¡Superstar actualizada exitosamente!');
    }

    public function destroy(Superstar $superstar)
    {
        $superstar->delete();

        return redirect()->route('superstars.index')
            ->with('success', '¡Superstar eliminada exitosamente!');
    }
}