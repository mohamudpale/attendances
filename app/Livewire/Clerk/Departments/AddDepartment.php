<?php

namespace App\Livewire\Clerk\Departments;
use App\Models\Department;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class AddDepartment extends Component
{
    public $name = '';

     public $successMessage = '';

    public function save(){
        $this->validate([
            'name'=> 'required|string',
        ]);
        Department::create([
            'name' => $this->name,
        ]);
        $this->reset();
         Toaster::success('department added successfully!');
        return redirect()->route('department.index');


        

        // Auto-clear after 3 seconds
        $this->dispatchBrowserEvent('clear-success');

    }
    public function render()
    {
       
        return view('livewire.clerk.departments.add-department');
    }
}
