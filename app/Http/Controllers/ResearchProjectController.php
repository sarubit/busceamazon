<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResearchProjectRequest;
use App\Models\Image;
use App\Models\ResearchProject;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResearchProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $researchProjects = ResearchProject::all();
        return view('services.index-research-project', compact('researchProjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create-edit-research-project');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ResearchProjectRequest $request)
    {
        try {
            $researchProject = new ResearchProject();
            $researchProject->name = $request->name;
            $researchProject->slug = Str::slug($researchProject->name);
            $researchProject->description = $request->description;
            $researchProject->content = $request->content;

            if ($request->hasFile('dropzone-photo')) {
                $path = $request->file('dropzone-photo')->store('images/research-project', 'public');
                $researchProject->image_path = $path;
            }

            $saved = $researchProject->save();

            // Extrai URLs de imagens do conteúdo
            preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

            foreach ($matches[1] as $imageUrl) {
                $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
                $image = Image::where('path', $relativePath)->first();

                if ($image) {
                    $researchProject->images()->attach($image->id);
                }
            }

            if ($saved) {
                return redirect(route('admin.show.research.projects', $researchProject->slug))->with('success', 'Projeto cadastrado com sucesso!');
            } else {
                return redirect(route('research.projects.create'))->with('error', 'Falha ao cadastrar projeto.');
            }
        } catch (\Exception $e) {
            return redirect(route('research.projects.create'))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ResearchProject $researchProject)
    {
        return view('services.show-research-project', compact('researchProject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ResearchProject $researchProject)
    {
        return view('services.create-edit-research-project', compact('researchProject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ResearchProjectRequest $request, ResearchProject $researchProject)
    {

        try {
            $researchProject->name = $request->name;
            $researchProject->slug = Str::slug($researchProject->name);
            $researchProject->description = $request->description;
            $researchProject->content = $request->content;

            if ($request->hasFile('dropzone-photo')) {
                // Se a imagem já existe e foi alterada, deleta a imagem antiga
                if ($researchProject->image_path) {
                    // Deletar a imagem antiga do disco
                    Storage::disk('public')->delete($researchProject->image_path);
                }

                // Armazenar a nova imagem
                $path = $request->file('dropzone-photo')->store('images/research-project', 'public');
                $researchProject->image_path = $path;
            }

            $saved = $researchProject->update();

            preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

            $researchProject->images()->detach();

            foreach ($matches[1] as $imageUrl) {
                $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
                $image = Image::where('path', $relativePath)->first();

                if ($image) {
                    $researchProject->images()->attach($image->id);
                }
            }

            if ($saved) {
                return redirect(route('admin.show.research.projects', $researchProject->slug))->with('success', 'Projeto atualizado com sucesso!');
            } else {
                return redirect(route('research.projects.edit', $researchProject->slug))->with('error', 'Falha ao atualizar projeto.');
            }
        } catch (\Exception $e) {
            return redirect(route('research.projects.edit', $researchProject->slug))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ResearchProject $researchProject)
    {
        foreach ($researchProject->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();
        }

        if ($researchProject->image_path) {
            Storage::disk('public')->delete($researchProject->image_path);
        }

        $researchProject->delete();

        return redirect()->route('admin.research.projects')->with('success', 'Projeto de pesquisa deletado com sucesso!');
    }
}
