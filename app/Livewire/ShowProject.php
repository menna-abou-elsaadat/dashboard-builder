<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;

class ShowProject extends Component
{
    public $projectId;

    public function render()
    {
        $project = Project::findOrFail($this->projectId);
        return view('livewire.show-project', compact('project'));
    }

    public function mount($projectId)
    {
        $this->projectId = $projectId;
    }
}
