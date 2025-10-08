<?php

namespace App\Livewire\Clerk\Employee;

use Livewire\Component;
use App\Models\Employee;

use App\Models\Department;
use Livewire\Attributes\Title;
use Masmerise\Toaster\Toaster;

#[Title('employee Attendance | Add Employee')]

class AddEmployee extends Component
{
    public $departments = [];

    public $first_name ="";

    public $last_name ="";

    public $department = "";

    public function mount(){
        $this -> departments = Department::all();
    }

    public function save(){
        $this -> validate([
            'first_name'=> 'required|string',
            'last_name'=> 'required|string',
            'department'=> 'required|string',

        ]);
        Employee::create([
            'first_name'=> $this->first_name,
            'last_name'=> $this->last_name,
            'department_id'=> $this->department,
        ]);
        $this->reset();
        Toaster::success('employee added successfully');
        return redirect()->route('employee.index');
    }

    public function render()
    {
        return view('livewire.clerk.employee.add-employee');
    }
}
