<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use Livewire\Component;
use Livewire\WithPagination;

class LaboratoryTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterLaboratory()
    {
        return Laboratory::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('acronym', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $laboratories = $this->filterLaboratory();

        return view('livewire.admin.laboratory-table', [
            'laboratories' => $laboratories,
        ])->layout('admin.layouts.app');
    }
}
