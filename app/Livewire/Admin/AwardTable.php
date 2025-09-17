<?php

namespace App\Livewire\Admin;

use App\Models\Award;
use Livewire\Component;
use Livewire\WithPagination;

class AwardTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterAward()
    {
        return Award::where('award_name', 'like', '%' . $this->search . '%')
            ->orWhere('category', 'like', '%' . $this->search . '%')
            ->orWhere('project_name', 'like', '%' . $this->search . '%')
            ->orWhere('organization_name', 'like', '%' . $this->search . '%')
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $awards = $this->filterAward();

        return view('livewire.admin.award-table', [
            'awards' => $awards,
        ])->layout('admin.layouts.app');
    }
}
