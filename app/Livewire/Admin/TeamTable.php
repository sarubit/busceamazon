<?php

namespace App\Livewire\Admin;

use App\Models\Team;
use App\Models\TeamType;
use Livewire\Component;
use Livewire\WithPagination;

class TeamTable extends Component
{
    use WithPagination;

    public $search = '';
    public $teamTypes;
    public $selectedType;

    public function mount()
    {
        $this->teamTypes = TeamType::all();
    }

    public function filterTeams()
    {
        $query = Team::query();

        if ($this->selectedType && $this->selectedType !== '*') {
            $query->where('team_type_id', $this->selectedType);
        }

        if ($this->search) {
            $query->where(function ($queryBuilder) {
                $queryBuilder->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('name')->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teams = $this->filterTeams();

        return view('livewire.admin.team-table', [
            'teams' => $teams,
        ])->layout('admin.layouts.app');
    }
}
