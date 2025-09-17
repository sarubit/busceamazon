<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaboratoryRequest;
use App\Models\Image;
use App\Models\Laboratory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LaboratoryController extends Controller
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
    public function create(): View
    {
        return view('create-edit-laboratory');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LaboratoryRequest $request): RedirectResponse
    {
        $laboratory = new Laboratory();
        $laboratory->name = $request->name;
        $laboratory->acronym = Str::upper($request->acronym);
        $laboratory->slug = Str::slug($laboratory->name);
        $laboratory->content = $request->content;

        $laboratory->save();

        // Extrair URLs de imagens do conteúdo
        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $laboratory->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.laboratories', $laboratory->slug))->with('success', 'Laboratório criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Laboratory $laboratory): View
    {
        return view('laboratory', compact('laboratory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laboratory $laboratory)
    {
        return view('create-edit-laboratory', compact('laboratory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaboratoryRequest $request, Laboratory $laboratory): RedirectResponse
    {
        $laboratory->name = $request->name;
        $laboratory->acronym = Str::upper($request->acronym);
        $laboratory->slug = Str::slug($laboratory->name);
        $laboratory->content = $request->content;

        $laboratory->update();

        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        $laboratory->images()->detach();

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $laboratory->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.laboratories', $laboratory->slug))->with('success', 'Laboratório atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laboratory $laboratory)
    {
        foreach ($laboratory->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();
        }

        $laboratory->delete();

        return redirect()->route('admin.laboratories')->with('success', 'Laboratório deletado com sucesso!');

    }
}
