<?php

namespace App\Livewire\Admin;

use App\Models\Honor;
use Livewire\Component;
use Livewire\WithPagination;

class HonorTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterHonor()
    {
        return Honor::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%')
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
        $honors = $this->filterHonor();

        return view('livewire.admin.honor-table', [
            'honors' => $honors,
        ])->layout('admin.layouts.app');
    }

}
