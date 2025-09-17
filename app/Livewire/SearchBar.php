<?php

namespace App\Livewire;

use App\Models\Laboratory;
use App\Models\News;
use App\Models\Event;
use App\Models\Software;
use App\Models\ResearchProject;
use Livewire\Component;
use Str;

class SearchBar extends Component
{
    public $search = '';
    public $maxResultsPerType = 5;

    public function search()
    {
        if (empty($this->search)) {
            return collect();
        }

        $searchTerm = '%' . $this->search . '%';

        $results = collect()
            ->merge($this->searchNews($searchTerm))
            ->merge($this->searchEvents($searchTerm))
            ->merge($this->searchSoftware($searchTerm))
            ->merge($this->searchResearchProjects($searchTerm))
            ->merge($this->searchLaboratory($searchTerm))
            ->sortByDesc('created_at')
            ->take($this->maxResultsPerType * 4);
        return $results;
    }

    protected function searchNews($searchTerm)
    {
        return News::where('title', 'like', $searchTerm)
            ->orWhere('content', 'like', $searchTerm)
            ->limit($this->maxResultsPerType)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'news',
                    'abstract' => Str::limit(
                        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($item->content)))),
                        60,
                    ),
                    'id' => $item->id,
                    'title' => $item->title,
                    'category' => 'Notícia',
                    'route' => route('news.show', [$item->id, $item->slug]),
                    'created_at' => $item->created_at
                ];
            });
    }

    protected function searchEvents($searchTerm)
    {
        return Event::where('title', 'like', $searchTerm)
            ->orWhere('content', 'like', $searchTerm)
            ->limit($this->maxResultsPerType)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'event',
                    'abstract' => Str::limit(
                        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($item->description ?: $item->content)))),
                        60,
                    ),
                    'id' => $item->id,
                    'title' => $item->title,
                    'category' => 'Evento',
                    'route' => route('event.show', [$item->id, $item->slug]),
                    'created_at' => $item->created_at
                ];
            });
    }

    protected function searchSoftware($searchTerm)
    {
        return Software::where('name', 'like', $searchTerm)
            ->orWhere('description', 'like', $searchTerm)
            ->orWhere('content', 'like', $searchTerm)
            ->limit($this->maxResultsPerType)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'software',
                    'abstract' => Str::limit(
                        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($item->description ?: $item->content)))),
                        60,
                    ),
                    'id' => $item->id,
                    'title' => $item->name,
                    'category' => 'Software',
                    'route' => route('software.show', $item->slug),
                    'created_at' => $item->created_at
                ];
            });
    }

    protected function searchResearchProjects($searchTerm)
    {
        return ResearchProject::where('name', 'like', $searchTerm)
            ->orWhere('description', 'like', $searchTerm)
            ->orWhere('content', 'like', $searchTerm)
            ->limit($this->maxResultsPerType)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'research',
                    'abstract' => Str::limit(
                        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($item->description ?: $item->content)))),
                        60,
                    ),
                    'id' => $item->id,
                    'title' => $item->name ?: $item->title,
                    'category' => 'Projeto',
                    'route' => route('research.project.show', $item->slug),
                    'created_at' => $item->created_at
                ];
            });
    }
    protected function searchLaboratory($searchTerm)
    {
        return Laboratory::where('name', 'like', $searchTerm)
            ->orWhere('acronym', 'like', $searchTerm)
            ->orWhere('content', 'like', $searchTerm)
            ->limit($this->maxResultsPerType)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'laboratory',
                    'abstract' => Str::limit(
                        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($item->description ?: $item->content)))),
                        60,
                    ),
                    'id' => $item->id,
                    'title' => $item->name ?: $item->title,
                    'category' => 'Laboratorio',
                    'route' => route('laboratory.show', $item->slug),
                    'created_at' => $item->created_at
                ];
            });
    }

    public function render()
    {
        return view('livewire.search-bar', [
            'results' => $this->search(),
        ])->layout('admin.layouts.app');
    }
}