<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    // 1. Get employees for the logged-in company ONLY
    public function index() {
        // get currently authenticated company
        $company = Auth::user();
        return response()->json($company->employees);
    }

    // 2. Add new employee by logged in company
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees',
            'password' => 'required',
            'position' => 'required',
            'salary' => 'required'
        ]);

        $employee = Auth::user()->employees()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'position' => $request->position,
            'salary' => $request->salary,
        ]);

        return response()->json($employee, 201);
    }

    // 3. Update employee
    public function update(Request $request, $id) {
        $employee = Auth::user()->employees()->findOrFail($id);

        $employee->update($request->only(['salary', 'position']));

        return response()->json(['message' => 'Updated successfully', 'data' => $employee]);
    }

    // 4. Delete employee
    public function destroy($id) {
        $employee = Auth::user()->employees()->findOrFail($id);
        $employee->delete();

        return response()->json(['message' => 'Employee deleted']);
    }

    // 5. Show all employees with company names without middleware
    public function showAllPublic() {
        return response()->json(Employee::with('company:id,name')->get());
    }
}
