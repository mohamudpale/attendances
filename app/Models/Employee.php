<?php

namespace App\Models;

//use App\Models\Departments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'department_id',
       
    ];

    public function department(): BelongsTo{
        
        return $this->belongsTo(Department::class);
    }
    public function attendances(): HasMany{
        return $this ->hasMany(attendance::class);
    }
}
