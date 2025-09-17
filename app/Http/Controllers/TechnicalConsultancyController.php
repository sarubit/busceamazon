<?php

namespace App\Http\Controllers;

use App\Http\Requests\TechnicalConsultancyRequest;
use App\Models\TechnicalConsultancy;
use Illuminate\Support\Str;

class TechnicalConsultancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $technicalConsultancies = TechnicalConsultancy::all();
        return view('services.index-technical-consultancy', compact('technicalConsultancies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create-edit-technical-consultancy');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TechnicalConsultancyRequest $request)
    {
        $saved = TechnicalConsultancy::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'benefits' => $request->benefits
        ]);

        if ($saved) {
            return redirect(route('admin.show.technical.consultancy', $saved->slug))->with('success', 'Consultoria cadastrado com sucesso!');
        } else {
            return redirect(route('technical-consultancy.create'))->with('error', 'Falha ao cadastrar consultoria.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TechnicalConsultancy $technicalConsultancy)
    {
        // 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TechnicalConsultancy $technicalConsultancy)
    {
        return view('services.create-edit-technical-consultancy', compact('technicalConsultancy'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TechnicalConsultancyRequest $request, TechnicalConsultancy $technicalConsultancy)
    {
        $saved = $technicalConsultancy->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'benefits' => $request->benefits
        ]);

        if ($saved) {
            return redirect(route('admin.show.technical.consultancy', $technicalConsultancy->slug))->with('success', 'Consultoria atualizada com sucesso!');
        } else {
            return redirect(route('technical-consultancy.update', $technicalConsultancy->slug))->with('error', 'Falha ao atualizar consultoria.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TechnicalConsultancy $technicalConsultancy)
    {
        $technicalConsultancy->delete();

        return redirect()->route('admin.technical.consultancy')->with('success', 'Consultoria deletada com sucesso!');
    }
}
