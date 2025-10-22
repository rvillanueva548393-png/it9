<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'position',
        'department',
        'contact_number',
        'address',
        'face_picture',
    ];

    // Accessor to get the full name easily
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Defines the relationship: An employee has many attendance records
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}