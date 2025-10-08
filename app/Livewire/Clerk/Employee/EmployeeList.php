<?php

namespace App\Livewire\Clerk\Employee;

use App\Models\Employee;
use Livewire\Component;


class EmployeeList extends Component
{

    public function delete($id){
        Employee::find($id)->delete();
        return redirect()->route('employee.index');
    }


    public function render()
    {
        return view('livewire.clerk.employee.employee-list', [
            'employees' => Employee::all()
        ] );
    }
}
