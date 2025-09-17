<?php

namespace App\Http\Controllers;

use App\Http\Requests\SoftwareRequest;
use App\Models\Image;
use App\Models\Software;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SoftwareController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $softwares = Software::all();
        return view('services.index-software', compact('softwares'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create-edit-software');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SoftwareRequest $request)
    {
        try {
            $software = new Software();
            $software->name = $request->name;
            $software->slug = Str::slug($software->name);
            $software->description = $request->description;
            $software->content = $request->content;

            if ($request->hasFile('dropzone-photo')) {
                $path = $request->file('dropzone-photo')->store('images/software', 'public');
                $software->image_path = $path;
            }

            $saved = $software->save();

            // Extrai URLs de imagens do conteúdo
            preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

            foreach ($matches[1] as $imageUrl) {
                $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
                $image = Image::where('path', $relativePath)->first();

                if ($image) {
                    $software->images()->attach($image->id);
                }
            }

            if ($saved) {
                return redirect(route('admin.show.software', $software->slug))->with('success', 'Software cadastrado com sucesso!');
            } else {
                return redirect(route('software.create'))->with('error', 'Falha ao cadastrar software.');
            }
        } catch (\Exception $e) {
            return redirect(route('software.create'))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Software $software)
    {
        return view('services.show-software', compact('software'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Software $software)
    {
        return view('services.create-edit-software', compact('software'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SoftwareRequest $request, Software $software)
    {
        try {
            $software->name = $request->name;
            $software->slug = Str::slug($software->name);
            $software->description = $request->description;
            $software->content = $request->content;

            if ($request->hasFile('dropzone-photo')) {
                // Se a imagem já existe e foi alterada, deleta a imagem antiga
                if ($software->image_path) {
                    // Deletar a imagem antiga do disco
                    Storage::disk('public')->delete($software->image_path);
                }

                // Armazenar a nova imagem
                $path = $request->file('dropzone-photo')->store('images/software', 'public');
                $software->image_path = $path;
            }

            $saved = $software->update();

            preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

            $software->images()->detach();

            foreach ($matches[1] as $imageUrl) {
                $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
                $image = Image::where('path', $relativePath)->first();

                if ($image) {
                    $software->images()->attach($image->id);
                }
            }

            if ($saved) {
                return redirect(route('admin.show.software', $software->slug))->with('success', 'Software atualizado com sucesso!');
            } else {
                return redirect(route('software.edit', $software->slug))->with('error', 'Falha ao atualizar software.');
            }
        } catch (\Exception $e) {
            return redirect(route('software.edit', $software->slug))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Software $software)
    {
        foreach ($software->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();
        }

        if ($software->image_path) {
            Storage::disk('public')->delete($software->image_path);
        }

        $software->delete();

        return redirect()->route('admin.research.projects')->with('success', 'Software deletado com sucesso!');
    }
}
