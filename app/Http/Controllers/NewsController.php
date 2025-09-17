<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Models\Image;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $newsList = News::orderByDesc('created_at')->paginate(12);
        return view('news', compact('newsList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('create-edit-news');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsRequest $request): RedirectResponse
    {
        $news = new News();
        $news->title = $request->title;
        $news->slug = Str::slug($news->title);
        $news->content = $request->content;

        $news->save();

        // Extrair URLs de imagens do conteúdo
        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $news->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.news', [$news->id, $news->slug]))->with('success', 'Notícia criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news): View
    {
        return view('show-news', compact('news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news): View
    {
        return view('create-edit-news', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $news->title = $request->title;
        $news->slug = Str::slug($request->title);
        $news->content = $request->content;

        $news->update();

        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        $news->images()->detach();

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $news->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.news', [$news->id, $news->slug]))->with('success', 'Notícia atualizada com sucesso.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        foreach ($news->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();
        }

        $news->delete();

        return redirect()->route('admin.news')->with('success', 'Notícia deletada com sucesso!');

    }

}
