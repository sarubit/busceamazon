<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use App\Http\Requests\AwardRequest;
use App\Models\Award;
use Illuminate\Support\Facades\Storage;

class AwardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ceamazon.create-edit-award');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AwardRequest $request)
    {
        try {
            $award = new Award();
            $award->award_name = $request->award_name;
            $award->category = $request->category;
            $award->position = $request->position;
            $award->award_date = $request->award_date;
            $award->project_name = $request->project_name;
            $award->organization_name = $request->organization_name;
            $award->description = $request->description;
            $award->authors = $request->authors;

            if ($request->hasFile('dropzone-photo')) {
                $path = $request->file('dropzone-photo')->store('images/awards', 'public');
                $award->image_path = $path;
            }

            $saved = $award->save();

            if ($saved) {
                return redirect(route('admin.show.awards', $award->id))->with('success', 'Prêmio cadastrado com sucesso!');
            } else {
                return redirect(route('awards.create'))->with('error', 'Falha ao cadastrar prêmio.');
            }
        } catch (\Exception $e) {
            return redirect(route('awards.create'))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Award $award)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Award $award)
    {
        return view('ceamazon.create-edit-award', compact('award'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AwardRequest $request, Award $award)
    {
        try {
            $award->award_name = $request->award_name;
            $award->category = $request->category;
            $award->position = $request->position;
            $award->award_date = $request->award_date;
            $award->project_name = $request->project_name;
            $award->organization_name = $request->organization_name;
            $award->description = $request->description;
            $award->authors = $request->authors;

            if ($request->hasFile('dropzone-photo')) {
                // Se a imagem já existe e foi alterada, deleta a imagem antiga
                if ($award->image_path) {
                    // Deletar a imagem antiga do disco
                    Storage::disk('public')->delete($award->image_path);
                }

                // Armazenar a nova imagem
                $path = $request->file('dropzone-photo')->store('images/awards', 'public');
                $award->image_path = $path;
            }

            $saved = $award->save();

            if ($saved) {
                return redirect(route('admin.show.awards', $award->id))->with('success', 'Prêmio atualizado com sucesso!');
            } else {
                return redirect(route('awards.update', $award->id))->with('error', 'Falha ao atualizar prêmio.');
            }
        } catch (\Exception $e) {
            return redirect(route('awards.update', $award->id))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Award $award)
    {
        if ($award->image_path) {
            Storage::disk('public')->delete($award->image_path);
        }

        $award->delete();

        return redirect()->route('admin.awards')->with('success', 'Prêmio deletado com sucesso!');
    }
}
