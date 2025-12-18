<?php

namespace App\Livewire\Containers;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Container;

class ContainerManagementTable extends Component
{
    use WithPagination;

    public $search = '';
    public $areaFilter = '';
    public $perPage = 10;
    public $sortField = 'area';
    public $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'areaFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingAreaFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteContainer($containerId)
    {
        if (!auth()->user()->can('containers.delete')) {
            session()->flash('error', 'No tienes permiso para eliminar containers.');
            return;
        }

        $container = Container::find($containerId);

        if ($container) {
            if ($container->documents()->count() > 0) {
                session()->flash('error', 'No se puede eliminar un container con documentos asociados.');
                return;
            }

            $container->delete();
            session()->flash('success', 'Container eliminado exitosamente.');
        }
    }

    public function render()
    {
        $containers = Container::query()
            ->withCount('documents')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('area', 'like', '%' . $this->search . '%')
                        ->orWhere('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->areaFilter, function ($query) {
                $query->where('area', $this->areaFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $areas = Container::select('area')->distinct()->orderBy('area')->pluck('area');

        return view('livewire.containers.container-management-table', [
            'containers' => $containers,
            'areas' => $areas,
        ]);
    }
}
