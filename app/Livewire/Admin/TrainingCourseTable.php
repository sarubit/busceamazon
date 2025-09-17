<?php

namespace App\Livewire\Admin;

use App\Models\TrainingCourse;
use Livewire\Component;
use Livewire\WithPagination;

class TrainingCourseTable extends Component
{
    use WithPagination;

    public $search = '';

    public function filterTrainingCourse()
    {
        return TrainingCourse::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%')
            ->orWhere('estimated_offer', 'like', '%' . $this->search . '%')
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $trainingCourses = $this->filterTrainingCourse();

        return view('livewire.admin.training-course-table', [
            'trainingCourses' => $trainingCourses,
        ])->layout('admin.layouts.app');
    }
}
