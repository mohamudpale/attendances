<?php

use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Clerk\Departments\EditDepartment;
use App\Livewire\Clerk\Departments\AddDepartment;
use App\Livewire\Clerk\Attendance\AttendancePage;

use App\Livewire\Clerk\Departments\DepartmentList;
use App\Livewire\Clerk\Employee\AddEmployee;
use App\Livewire\Clerk\Employee\EditEmployee;
use App\Livewire\Clerk\Employee\EmployeeList;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified','clerk'])

    ->name('clerk.dashboard');
Route::middleware(['auth'])->group(function(){
    //employee
Route::get('/employee-list', EmployeeList::class)->name('employee.index');    
Route::get('/create/employee', AddEmployee::class)->name('employee.create');
Route::get('edit/employee/{id}', EditEmployee::class)->name('employee.edit');

//departments
Route::get('/department/list',DepartmentList::class)->name('department.index');
Route::get('/department/create',AddDepartment::class)->name('department.create');
Route::get('/department/edit/{id}',EditDepartment::class)->name('department.edit');

//attendance
Route::get('/attendance', AttendancePage::class)->name('attendance.page');
Route::get('/save/attendance',AttendancePage::class)->name('attendance.page');

});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::middleware(['admin','auth'])->group(function(){
    Route::get('/admin/dashboard',AdminDashboard::class)->name('admin.dashboard');
});

require __DIR__.'/auth.php';
