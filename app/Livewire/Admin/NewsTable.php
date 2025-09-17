<?php
namespace App\Livewire\Admin;

use App\Models\News;
use Livewire\Component;
use Livewire\WithPagination;

class NewsTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterNews()
    {
        return News::where('title', 'like', '%' . $this->search . '%')->orderByDesc('created_at')->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $news = $this->filterNews();

        return view('livewire.admin.news-table', [
            'news' => $news,
        ])->layout('admin.layouts.app');
    }
}

