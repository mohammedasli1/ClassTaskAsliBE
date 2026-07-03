<?php

namespace Modules\EmployeeManagement\app\Repositories;

use Modules\EmployeeManagement\app\Models\Employee;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    protected $model;

    public function __construct(Employee $employee)
    {
        $this->model = $employee;
    }

    // ---------------------------------------------------------------
    // CRUD
    // ---------------------------------------------------------------

    /**
     * Return all employees (all stored + computed columns).
     */
    public function getAll()
    {
        return $this->model->orderBy('id', 'desc')->get();
    }

    /**
     * Find a single employee by primary key.
     */
    public function findById($id)
    {
        return $this->model->find($id);
    }

    /**
     * Create employee - computes tax, bonus, net salaries before saving.
     */
    public function create(array $data)
    {
        $computed = $this->computeSalaryFields(
            $data['salary'],
            $data['designation']
        );

        return $this->model->create(array_merge($data, $computed));
    }

    /**
     * Update only phone and salary (+ recompute all derived fields).
     */
    public function update($id, array $data)
    {
        $employee = $this->model->find($id);

        if (!$employee) {
            return null;
        }

        // Resolve which salary to use for recomputation
        $salary      = $data['salary']      ?? $employee->salary;
        $designation = $employee->designation; // designation is NOT editable per spec

        $computed = $this->computeSalaryFields($salary, $designation);

        $employee->update(array_merge(
            ['phone' => $data['phone'] ?? $employee->phone, 'salary' => $salary],
            $computed
        ));

        return $employee->fresh();
    }

    /**
     * Delete an employee by ID.
     */
    public function delete($id)
    {
        $employee = $this->model->find($id);

        if (!$employee) {
            return false;
        }

        return $employee->delete();
    }

    /**
     * Search employees by phone (partial match).
     */
    public function searchByPhone(string $phone)
    {
        return $this->model
            ->where('phone', 'like', '%' . $phone . '%')
            ->get();
    }

    // ---------------------------------------------------------------
    // Private helpers
    // ---------------------------------------------------------------

    /**
     * Compute all derived salary fields based on business rules:
     *
     * Monthly Tax:
     *   salary >= 150,000  → salary * 5%
     *   salary >= 100,000  → salary * 3%
     *   salary <  100,000  → 0
     *
     * Yearly Increasing Bonus (based on designation):
     *   Manager   → salary * 5%
     *   Senior    → salary * 3%
     *   Associate → salary * 1%
     *   Intern    → 0
     *
     * Monthly Net Salary = salary - monthly_tax_value
     * Yearly Net Salary  = (monthly_net_salary * 12) + yearly_increasing_bonus
     */
    private function computeSalaryFields(float $salary, string $designation): array
    {
        // --- Monthly Tax ---
        if ($salary >= 150000) {
            $monthlyTax = $salary * 0.05;
        } elseif ($salary >= 100000) {
            $monthlyTax = $salary * 0.03;
        } else {
            $monthlyTax = 0;
        }

        // --- Yearly Increasing Bonus (based on monthly salary) ---
        $designation = strtolower(trim($designation));

        if ($designation === 'manager') {
            $yearlyBonus = $salary * 0.05;
        } elseif ($designation === 'senior' || $designation === 'senior developer') {
            $yearlyBonus = $salary * 0.03;
        } elseif ($designation === 'associate') {
            $yearlyBonus = $salary * 0.01;
        } else {
            // Intern or any other
            $yearlyBonus = 0;
        }

        // --- Net Salaries ---
        $monthlyNetSalary = $salary - $monthlyTax;
        $yearlyNetSalary  = ($monthlyNetSalary * 12) + $yearlyBonus;

        return [
            'monthly_tax_value'      => round($monthlyTax, 2),
            'yearly_increasing_bonus' => round($yearlyBonus, 2),
            'monthly_net_salary'     => round($monthlyNetSalary, 2),
            'yearly_net_salary'      => round($yearlyNetSalary, 2),
        ];
    }
}
