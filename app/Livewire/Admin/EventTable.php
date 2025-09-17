<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithPagination;

class EventTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterEvent()
    {
        return Event::where('title', 'like', '%' . $this->search . '%')->orderByDesc('created_at')->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $events = $this->filterEvent();

        return view('livewire.admin.event-table', [
            'events' => $events,
        ])->layout('admin.layouts.app');
    }
}
