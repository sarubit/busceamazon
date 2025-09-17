<?php
namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ProductionFilter extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedYear;
    public $productionType;
    public $years = [];

    public function mount($productionType)
    {
        $this->productionType = $productionType;
        $this->years = range(Carbon::now()->year, 2010);
        $this->selectedYear = '*';
    }

    public function filterProductions()
    {
        $query = $this->productionType->productions();

        if ($this->selectedYear && $this->selectedYear !== '*') {
            $query->whereYear('date', $this->selectedYear);
        }

        if ($this->search) {
            $query->where(function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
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
        return view('livewire.production-filter', [
            'productions' => $productions,
        ]);
    }
}
