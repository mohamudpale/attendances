<?php

namespace App\Livewire\Clerk\Employee;

use App\Models\Department;
use App\Models\Employee;

use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('employee Attendance | Edit Employee')]

class EditEmployee extends Component
{

      public $departments = [];

      public $first_name ="";

      public $last_name ="";

      public $department_id = "";

      public $employee_details ;


        public function mount($id){
            $this->employee_details = Employee::find($id);


            $this->fill([
             'first_name'=>$this->employee_details->first_name,
            'last_name'=> $this->employee_details->last_name,
            'department'=> $this->employee_details->department,
            ]);
        $this -> departments = Department::all();
         }
        /*$employee = Employee::find($this->employee_details->id)*/
       
        public function update(){
             $this -> validate([
            'first_name'=> 'required|string',
            'last_name'=> 'required|string',
            'department_id'=> 'required|string',

        ]);
          Employee::find($this->employee_details->id)->update([
       
             'first_name'=> $this->first_name,
            'last_name'=> $this->last_name,
            'department_id' => $this->department_id,
        ]);
        session()->flash('message', 'Employee saved successfully!');
        return redirect()->route('employee.index');
        }

    public function render()
    {
        return view('livewire.clerk.employee.edit-employee');
    }
}
