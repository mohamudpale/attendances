<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Attendance extends Model
{
    protected $fillable = [
       'first_name',
       'last_name',
       'department',
        'date',
        'time_in',
        'lunch',
        'time_out',
        'working_hours',
    ];

    /**
     * Relationships
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Accessor: Calculate working hours if missing.
     */
    public function getCalculatedWorkingHoursAttribute(): string
    {
        if ($this->time_in && $this->time_out) {
            $start = Carbon::parse($this->time_in);
            $end   = Carbon::parse($this->time_out);

            $hours = $end->diffInHours($start);

            // Deduct lunch (default 1h if lunch marked as taken)
            if ($this->lunch) {
                $hours -= 1;
            }

            return max($hours, 0) . 'h';
        }

        return '0h';
    }

    /**
     * Accessor: Display lunch duration.
     */
    public function getLunchDurationAttribute(): string
    {
        // If "lunch" is a boolean or not null → assume 1 hour lunch
        if ($this->lunch) {
            return '1h';
        }

        // You can expand this if you store lunch start/end times
        return '--';
    }
}
