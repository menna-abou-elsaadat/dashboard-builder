<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Http\Requests\ProjectRequest;
use App\Services\ProjectService;

class CreateProject extends Component
{
    public $name;
    public $tables_count = 0;
    public $tables = [];

    public function render()
    {
        return view('livewire.create-project');
    }
    public function refresh()
    {
        $this->render();
    }
    public function createTable()
    {
        $this->tables_count++;
        $new_table = [
            'id' => $this->tables_count,
            'name' => '',
        ];
        $this->tables[] = $new_table;
    }

    public function addColumn($tableId)
    {
        foreach ($this->tables as &$table) {
            if ($table['id'] === $tableId) {
                if (!isset($table['columns'])) {
                    $table['columns'] = [];
                }
                $columnCount = count($table['columns']);
                $newColumn = [
                    'id' => $columnCount + 1,
                    'name' => '',
                ];
                $table['columns'][] = $newColumn;
                break;
            }
        }
    }

    public function removeColumn($tableId, $columnId)
    {
        foreach ($this->tables as &$table) {
            if ($table['id'] === $tableId) {
                if (isset($table['columns'])) {
                    $table['columns'] = array_filter($table['columns'], function ($column) use ($columnId) {
                        return $column['id'] !== $columnId;
                    });
                }
                break;
            }
        }
    }

    public function addRelationship($tableId)
    {
        foreach ($this->tables as &$table) {
            if ($table['id'] === $tableId) {
                if (!isset($table['relationships'])) {
                    $table['relationships'] = [];
                }
                $relationshipCount = count($table['relationships']);
                $newRelationship = [
                    'id' => $relationshipCount + 1,
                    'name' => '',
                    'type' => '',
                    'related_table' => '',
                ];
                $table['relationships'][] = $newRelationship;
                break;
            }
        }
    }

    public function removeRelationship($tableId, $relationshipId)
    {
        foreach ($this->tables as &$table) {
            if ($table['id'] === $tableId) {
                if (isset($table['relationships'])) {
                    $table['relationships'] = array_filter($table['relationships'], function ($relationship) use ($relationshipId) {
                        return $relationship['id'] !== $relationshipId;
                    });
                }
                break;
            }
        }
    }

    public function removeTable($tableId)
    {
        $this->tables = array_filter($this->tables, function ($table) use ($tableId) {
            return $table['id'] !== $tableId;
        });
    }

    public function saveProject()
    {
        $this->validate((new ProjectRequest())->rules());
        // Logic to create the project goes here
        $projectService = new ProjectService();
        $project = $projectService->createProject(auth()->id(), $this->name, $this->tables);
        session()->flash('message', 'Project created successfully!');
        redirect()->route('show-project', $project->id);
    }
}
