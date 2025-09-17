<?php

namespace App\Livewire\Admin;

use App\Models\Production;
use App\Models\ProductionType;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ProductionTable extends Component
{
    use WithPagination;

    public $search = '';
    public $productionTypes;
    public $selectedYear;
    public $years = [];
    public $selectedType;

    public function mount()
    {
        $this->productionTypes = ProductionType::all();
        $this->years = range(Carbon::now()->year, 2010);
    }

    public function filterProductions()
    {
        $query = Production::query();

        if ($this->selectedType && $this->selectedType !== '*') {
            $query->where('production_type_id', $this->selectedType);
        }

        if ($this->selectedYear && $this->selectedYear !== '*') {
            $query->whereYear('date', $this->selectedYear);
        }

        if ($this->search) {
            $query->where(function ($queryBuilder) {
                $queryBuilder->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('abstract', 'like', '%' . $this->search . '%')
                    ->orWhereHas('authors', function ($query) {
                        $query->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('conferenceArticle', function ($query) {
                        $query->where('conference', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('journalArticle', function ($query) {
                        $query->where('journal', 'like', '%' . $this->search . '%')
                            ->orWhere('issn', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('academicDocument', function ($query) {
                        $query->where('supervisor', 'like', '%' . $this->search . '%')
                            ->orWhere('co_supervisor', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy('title')->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $productions = $this->filterProductions();

        return view('livewire.admin.production-table', [
            'productions' => $productions,
        ])->layout('admin.layouts.app');
        ;
    }
}
