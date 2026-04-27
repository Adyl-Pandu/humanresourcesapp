<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class leave_request extends Model
{
    protected $fillable = [
        'employees_id',
        'leave_type',
        'start_date',
        'end_date',
        'status',
    ];

    public function employees()
    {
        return $this->BelongsTo(Employee::class);
    }
}
