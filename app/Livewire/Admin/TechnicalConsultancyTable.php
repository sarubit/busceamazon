<?php

namespace App\Livewire\Admin;

use App\Models\TechnicalConsultancy;
use Livewire\Component;
use Livewire\WithPagination;

class TechnicalConsultancyTable extends Component
{

    use WithPagination;

    public $search = '';

    public function filterTechnicalConsultancy()
    {
        return TechnicalConsultancy::where('name', 'like', '%' . $this->search . '%')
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
        $technicalConsultancies = $this->filterTechnicalConsultancy();

        return view('livewire.admin.technical-consultancy-table', [
            'technicalConsultancies' => $technicalConsultancies,
        ])->layout('admin.layouts.app');
    }
}
