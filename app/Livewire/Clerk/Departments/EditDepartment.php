<?php

namespace App\Livewire\Clerk\Departments;
use App\Models\Department; 
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class EditDepartment extends Component

{
    public $name = '';
    public $department_details;
         public function mount($id){
            $this->department_details = Department::find($id);


            $this->fill([
             'name'=>$this->department_details->name,
            
            ]);
       
         }
        /*$employee = Employee::find($this->employee_details->id)*/
       
        public function update(){
             $this -> validate([
            'name'=> 'required|string',
            

        ]);
          Department::find($this->department_details->id)->update([
       
             'name'=> $this->name,
            
        ]);
         $this->reset();
         Toaster::success('department edited successfully');
        return redirect()->route('department.index');
        }






    public function render()
    {
        return view('livewire.clerk.departments.edit-department');
    }
}
