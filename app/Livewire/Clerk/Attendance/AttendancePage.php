<?php

namespace App\Livewire\Clerk\Attendance;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Attendance;
use Livewire\WithPagination;

class AttendancePage extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedRecords = [];
    public $attendances = [];

    // Reset page when searching
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        // Validate attendance inputs
        $this->validate([
            'attendances.*.date' => 'required|date',
            'attendances.*.time_in' => 'required',
            'attendances.*.lunch' => 'required',
            'attendances.*.time_out' => 'required',
            'attendances.*.working_hours' => 'required',
        ]);

        foreach ($this->selectedRecords as $employeeId) {
            $employee = Employee::find($employeeId);
            if (!$employee) continue;

            $data = $this->attendances[$employeeId] ?? [];

            Attendance::create([
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'department' => $employee->department->name ?? 'N/A',
                'date' => $data['date'] ?? now()->format('Y-m-d'),
                'time_in' => $data['time_in'] ?? '08:00:00',
                'lunch' => $data['lunch'] ?? '01:00:00',
                'time_out' => $data['time_out'] ?? '17:00:00',
                'working_hours' => $data['working_hours'] ?? '08:00:00',
            ]);
        }

        $this->selectedRecords = [];
        session()->flash('message', 'Attendance saved successfully!');
    }

    public function render()
    {
        $records = Employee::where('first_name', 'like', '%'.$this->search.'%')
            ->orWhere('last_name', 'like', '%'.$this->search.'%')
            ->orWhereHas('department', function($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            })
            ->paginate(7);

        return view('livewire.clerk.attendance.attendance-page', [
            'records' => $records
        ]);
    }
}
