<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Presences extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employees_id',
        'check_in',
        'check_out',
        'date',
        'status'
    ];

    public function employees()
    {
        return $this->belongsTo(Employee::class);
    }
}
