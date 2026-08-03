<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectTable;
use App\Models\TableColumn;

class ProjectService
{
    public function createProject($userId, $name, $tables)
    {
        $project = Project::create(['user_id' => $userId, 'name' => $name]);

        foreach ($tables as $tableData) {
            $table = new ProjectTable([
                'name' => $tableData['name'],
            ]);
            if(isset($tableData['relationship'])) {
                $table->relationship = $tableData['relationship'];
                $table->related_table_id = $tableData['table_id'] ?? null;
            }
            $project->tables()->save($table);

            foreach ($tableData['columns'] as $columnData) {
                $column = new TableColumn([
                    'name' => $columnData['name'],
                    'data_type' => $columnData['data_type'],
                ]);
                $table->columns()->save($column);
            }
        }

        return $project;
    }

    public function UpdateProject($projectId, $name, $tables)
    {
        $project = Project::findOrFail($projectId);
        $project->update(['name' => $name]);

        // Delete existing tables and columns
        foreach ($project->tables as $table) {
            $table->columns()->delete();
            $table->delete();
        }

        // Create new tables and columns
        foreach ($tables as $tableData) {
            $table = new ProjectTable([
                'name' => $tableData['name'],
            ]);
            $project->tables()->save($table);

            foreach ($tableData['columns'] as $columnData) {
                $column = new TableColumn([
                    'name' => $columnData['name'],
                    'data_type' => $columnData['data_type'],
                ]);
                $table->columns()->save($column);
            }
        }

        return $project;
    }
}