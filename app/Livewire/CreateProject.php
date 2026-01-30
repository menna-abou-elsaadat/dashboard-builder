<?php

namespace App\Livewire;

use Livewire\Component;

class CreateProject extends Component
{
    public $name;
    public function render()
    {
        return view('livewire.create-project');
    }

    public function createProject()
    {
        $this->validate([
            'name' => 'required|min:3',
        ]);

        // Logic to create the project goes here

        session()->flash('message', 'Project created successfully!');
        $this->name = '';
    }
}
