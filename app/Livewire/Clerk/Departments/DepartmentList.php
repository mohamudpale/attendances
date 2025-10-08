<?php

namespace App\Livewire\Clerk\Departments;
use App\Models\Department;
use Livewire\Component;

class DepartmentList extends Component
{
     public function delete($id){
        Department::find($id)->delete();
        return redirect()->route('department.index');
    }

    public function render()
    {
        return view('livewire.clerk.departments.department-list',[
            'departments'=> Department::all()
        ]);
    }
}
