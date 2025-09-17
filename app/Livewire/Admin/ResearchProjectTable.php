<?php

namespace App\Livewire\Admin;

use App\Models\ResearchProject;
use Livewire\Component;
use Livewire\WithPagination;

class ResearchProjectTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterResearchProject()
    {
        return ResearchProject::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%')
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $researchProjects = $this->filterResearchProject();

        return view('livewire.admin.research-project-table', [
            'researchProjects' => $researchProjects,
        ])->layout('admin.layouts.app');
    }

}
