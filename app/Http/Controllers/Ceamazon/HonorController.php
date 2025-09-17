<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use App\Http\Requests\HonorRequest;
use App\Models\Honor;
use Illuminate\Support\Facades\Storage;

class HonorController extends Controller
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
        return view('ceamazon.create-edit-honor');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HonorRequest $request)
    {
        try {
            $honor = new Honor();
            $honor->name = $request->name;
            $honor->date = $request->date;
            $honor->organization_name = $request->organization_name;
            $honor->description = $request->description;

            if ($request->hasFile('dropzone-photo')) {
                $path = $request->file('dropzone-photo')->store('images/honors', 'public');
                $honor->image_path = $path;
            }

            $saved = $honor->save();

            if ($saved) {
                return redirect(route('admin.show.honors', $honor->id))->with('success', 'Honraria cadastrada com sucesso!');
            } else {
                return redirect(route('honors.create'))->with('error', 'Falha ao cadastrar honraria.');
            }
        } catch (\Exception $e) {
            return redirect(route('honors.create'))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Honor $honor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Honor $honor)
    {
        return view('ceamazon.create-edit-honor', compact('honor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HonorRequest $request, Honor $honor)
    {
        try {
            $honor->name = $request->name;
            $honor->date = $request->date;
            $honor->organization_name = $request->organization_name;
            $honor->description = $request->description;

            if ($request->hasFile('dropzone-photo')) {
                // Se a imagem já existe e foi alterada, deleta a imagem antiga
                if ($honor->image_path) {
                    // Deletar a imagem antiga do disco
                    Storage::disk('public')->delete($honor->image_path);
                }

                // Armazenar a nova imagem
                $path = $request->file('dropzone-photo')->store('images/honors', 'public');
                $honor->image_path = $path;
            }

            $saved = $honor->save();

            if ($saved) {
                return redirect(route('admin.show.honors', $honor->id))->with('success', 'Honraria atualizado com sucesso!');
            } else {
                return redirect(route('honors.update', $honor->id))->with('error', 'Falha ao atualizar honraria.');
            }
        } catch (\Exception $e) {
            return redirect(route('honors.update', $honor->id))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Honor $honor)
    {
        if ($honor->image_path) {
            Storage::disk('public')->delete($honor->image_path);
        }

        $honor->delete();

        return redirect()->route('admin.honors')->with('success', 'Honraria deletado com sucesso!');
    }
}
