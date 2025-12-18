<?php

namespace App\Livewire\Containers;

use App\Models\Container;
use Livewire\Component;
use Livewire\WithPagination;

class ContainerTable extends Component
{
    use WithPagination;

    public Container $container;
    public $search = '';
    public $perPage = 5;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount(Container $container)
    {
        $this->container = $container;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $documents = $this->container->documents()
            ->with(['user', 'files'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('cud', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.containers.container-table', [
            'documents' => $documents,
        ]);
    }
}
