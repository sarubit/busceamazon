<?php

namespace App\Livewire\Admin;

use App\Models\Software;
use Livewire\Component;
use Livewire\WithPagination;

class SoftwareTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterSoftware()
    {
        return Software::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%')
            ->orderByDesc('created_at')->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $softwares = $this->filterSoftware();

        return view('livewire.admin.software-table', [
            'softwares' => $softwares,
        ])->layout('admin.layouts.app');
    }

}
