<?php

namespace Modules\EmployeeManagement\app\Repositories;

interface EmployeeRepositoryInterface
{
    /**
     * Get all employees with all computed fields.
     */
    public function getAll();

    /**
     * Find a single employee by ID.
     */
    public function findById($id);

    /**
     * Create a new employee.
     * Takes raw user input; calculates tax, bonus, and net salaries internally.
     */
    public function create(array $data);

    /**
     * Update only phone and salary of an existing employee.
     * Recalculates all computed fields after update.
     */
    public function update($id, array $data);

    /**
     * Delete an employee by ID.
     */
    public function delete($id);

    /**
     * Search employees by an exact or partial phone number.
     */
    public function searchByPhone(string $phone);
}
