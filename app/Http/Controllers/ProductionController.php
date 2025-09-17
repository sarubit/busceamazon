<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductionRequest;
use App\Models\Production;
use App\Models\ProductionType;
use Illuminate\View\View;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProductionType $productionType): View
    {
        $productions = $productionType->productions()->with('authors')->get();

        return view('productions.index', compact('productionType', 'productions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $productionTypes = ProductionType::all();
        return view('productions.create-edit-productions', compact('productionTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductionRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Production $production)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Production $production): View
    {
        $productionTypes = ProductionType::all();
        return view('productions.create-edit-productions', compact('production', 'productionTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductionRequest $request, Production $production)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Production $production)
    {
        $production->delete();

        return redirect()->route('admin.productions')->with('success', 'Membro deletado com sucesso!');
    }
}
