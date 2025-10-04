<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('company')->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'document' => 'nullable|mimes:pdf|max:2048', // PDF only
        ]);
    
        $data = $request->all();
    
        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('documents', 'public');
        }
    
        Employee::create($data);
    
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }




    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('employees.edit', compact('employee', 'companies'));
    }




public function update(Request $request, Employee $employee)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'company_id' => 'required|exists:companies,id',
        'email' => 'nullable|email',
        'phone' => 'nullable|string',
        'document' => 'nullable|mimes:pdf|max:2048', // PDF only
    ]);

    $data = $request->all();

    if ($request->hasFile('document')) {
        if ($employee->document) {
            Storage::disk('public')->delete($employee->document);
        }
        $data['document'] = $request->file('document')->store('documents', 'public');
    }

    $employee->update($data);

    return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
}


    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
