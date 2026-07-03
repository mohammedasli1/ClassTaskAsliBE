<?php

namespace Modules\EmployeeManagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\EmployeeManagement\app\Repositories\EmployeeRepositoryInterface;
use Illuminate\Support\Facades\Validator;

class EmployeeManagementController extends Controller
{
    protected $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    // ---------------------------------------------------------------
    // GET /api/employees  (supports ?phone= search)
    // ---------------------------------------------------------------

    /**
     * Return all employees, or search by phone if ?phone= query param is present.
     */
    public function index(Request $request)
    {
        if ($request->has('phone') && $request->phone !== '') {
            $employees = $this->employeeRepository->searchByPhone($request->phone);
        } else {
            $employees = $this->employeeRepository->getAll();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $employees,
        ]);
    }

    // ---------------------------------------------------------------
    // POST /api/employees
    // ---------------------------------------------------------------

    /**
     * Create a new employee.
     * All computed fields (tax, bonus, net salaries) are handled in the repository.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:employees',
            'phone'       => 'required|string|max:50',
            'designation' => 'required|in:Intern,Associate,Senior,Senior Developer,Manager',
            'salary'      => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $employee = $this->employeeRepository->create($request->only(
            'name', 'email', 'phone', 'designation', 'salary'
        ));

        return response()->json([
            'status'  => 'success',
            'message' => 'Employee created successfully.',
            'data'    => $employee,
        ], 201);
    }

    // ---------------------------------------------------------------
    // GET /api/employees/{id}
    // ---------------------------------------------------------------

    /**
     * Return a single employee's full details.
     */
    public function show($id)
    {
        $employee = $this->employeeRepository->findById($id);

        if (!$employee) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Employee not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $employee,
        ]);
    }

    // ---------------------------------------------------------------
    // PUT /api/employees/{id}
    // ---------------------------------------------------------------

    /**
     * Update only phone and salary of an employee.
     * Computed fields are automatically recalculated in the repository.
     */
    public function update(Request $request, $id)
    {
        $employee = $this->employeeRepository->findById($id);

        if (!$employee) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Employee not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'phone'  => 'sometimes|required|string|max:50',
            'salary' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $updatedEmployee = $this->employeeRepository->update($id, $request->only('phone', 'salary'));

        return response()->json([
            'status'  => 'success',
            'message' => 'Employee updated successfully.',
            'data'    => $updatedEmployee,
        ]);
    }

    // ---------------------------------------------------------------
    // DELETE /api/employees/{id}
    // ---------------------------------------------------------------

    /**
     * Delete an employee by ID.
     */
    public function destroy($id)
    {
        $deleted = $this->employeeRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Employee not found or could not be deleted.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Employee deleted successfully.',
        ]);
    }
}
