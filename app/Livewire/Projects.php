<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;

class Projects extends Component
{
    public function render()
    {
        $projects = Project::where('user_id', auth()->id())->get();
        return view('livewire.projects', compact('projects'));
    }
}
