<?php

namespace Modules\EmployeeManagement\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 'salary' here is the monthly_salary_package input from the user.
     * All computed fields are populated by the repository before saving.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'designation',
        'salary',               // monthly salary package (user input)
        'monthly_tax_value',    // computed: based on salary tier
        'yearly_increasing_bonus', // computed: based on designation
        'monthly_net_salary',   // computed: salary - monthly_tax_value
        'yearly_net_salary',    // computed: (monthly_net_salary * 12) + yearly_increasing_bonus
    ];
}
