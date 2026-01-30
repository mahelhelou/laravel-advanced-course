<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Employee Registration
    public function registerEmployee(Request $request) {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees',
            'password' => 'required|min:6',
            'position' => 'required',
            'salary' => 'required',
            'company_id' => 'required|exists:companies,id'
        ]);

        $employee = Employee::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'position' => $data['position'],
            'salary' => $data['salary'],
            'company_id' => $data['company_id'],
        ]);

        return response()->json(['message' => 'Employee created successfully'], 201);
    }

    // 2. Login for Companies
    public function loginCompany(Request $request) {
        $company = Company::where('email', $request->email)->first();

        if (!$company || !Hash::check($request->password, $company->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $company->createToken('company-token')->plainTextToken;

        return response()->json(['token' => $token, 'type' => 'Company']);
    }

    // 3. Login for Employees
    public function loginEmployee(Request $request) {
        $employee = Employee::where('email', $request->email)->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $employee->createToken('employee-token')->plainTextToken;

        return response()->json(['token' => $token, 'type' => 'Employee']);
    }
}
