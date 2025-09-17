<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $events = Event::orderByDesc('created_at')->paginate(12);
        return view('event', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('create-edit-event');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request): RedirectResponse
    {
        $event = new Event();
        $event->title = $request->title;
        $event->slug = Str::slug($event->title);
        $event->content = $request->content;

        $event->save();

        // Extrair URLs de imagens do conteúdo
        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $event->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.event', [$event->id, $event->slug]))->with('success', 'Evento criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('show-event', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('create-edit-event', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventRequest $request, Event $event)
    {
        $event->title = $request->title;
        $event->slug = Str::slug($request->title);
        $event->content = $request->content;

        $event->update();

        preg_match_all('/<img.*?src=["\'](.*?)["\'].*?>/i', $request->content, $matches);

        $event->images()->detach();

        foreach ($matches[1] as $imageUrl) {
            $relativePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            $image = Image::where('path', $relativePath)->first();

            if ($image) {
                $event->images()->attach($image->id);
            }
        }

        return redirect(route('admin.show.event', [$event->id, $event->slug]))->with('success', 'Evento atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        foreach ($event->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            $image->delete();
        }

        $event->delete();

        return redirect()->route('admin.event')->with('success', 'Evento deletado com sucesso!');

    }
}
