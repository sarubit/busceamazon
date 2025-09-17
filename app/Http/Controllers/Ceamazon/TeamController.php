<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamRequest;
use App\Models\Team;
use App\Models\TeamType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(TeamType $teamType): View
    {
        $teamMembers = $teamType->teams()->orderBy('name')->get();

        return view('ceamazon.team', compact('teamType', 'teamMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $teamTypes = TeamType::all();
        return view('ceamazon.create-edit-team', compact('teamTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TeamRequest $request): RedirectResponse
    {
        try {
            $team = new Team();
            $team->team_type_id = $request->team_type;
            $team->name = $request->name;
            $team->email = $request->email;
            $team->lattes = $request->lattes;
            $team->linkedin = $request->linkedin;
            $team->researchgate = $request->researchgate;
            $team->description = $request->description;

            if ($request->hasFile('dropzone-photo')) {
                $path = $request->file('dropzone-photo')->store('images/team', 'public');
                $team->photo_path = $path;
            }

            $saved = $team->save();

            if ($saved) {
                return redirect()->route('admin.show.teams', $team->id)->with('success', 'Membro cadastrado com sucesso!');
            } else {
                return redirect()->route('teams.create')->with('error', 'Falha ao cadastrar membro.');
            }
        } catch (\Exception $e) {
            return redirect()->route('teams.create')->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        $teamTypes = TeamType::all();
        return view('ceamazon.create-edit-team', compact('teamTypes', 'team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TeamRequest $request, Team $team)
    {
        try {
            $team->team_type_id = $request->team_type;
            $team->name = $request->name;
            $team->email = $request->email;
            $team->lattes = $request->lattes;
            $team->linkedin = $request->linkedin;
            $team->researchgate = $request->researchgate;
            $team->description = $request->description;

            if ($request->hasFile('dropzone-photo')) {
                // Se a imagem já existe e foi alterada, deleta a imagem antiga
                if ($team->photo_path) {
                    // Deletar a imagem antiga do disco
                    Storage::disk('public')->delete($team->photo_path);
                }

                // Armazenar a nova imagem
                $path = $request->file('dropzone-photo')->store('images/team', 'public');
                $team->photo_path = $path;
            }

            $saved = $team->save();

            if ($saved) {
                return redirect(route('admin.show.teams', $team->id))->with('success', 'Membro atualizado com sucesso!');
            } else {
                return redirect(route('teams.update', $team->id))->with('error', 'Falha ao atualizar membro.');
            }
        } catch (\Exception $e) {
            return redirect(route('teams.update', $team->id))->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        if ($team->photo_path) {
            Storage::disk('public')->delete($team->photo_path);
        }

        $team->delete();

        return redirect()->route('admin.teams')->with('success', 'Membro deletado com sucesso!');
    }
}
