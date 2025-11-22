<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;
use App\Models\Language;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('languages')->get();

        return view('employees.index', compact('employees'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $languages = Language::all();
        return  view('employees.create', compact('languages'));

    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(EmployeeStoreRequest $request)
{
    
    $employee = Employee::create($request->validated());

  
    $employee->languages()->sync($request->input('languages', []));

    return redirect()->route('employees.index')->with('success', 'Employee Created Successfully');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $languages = Language::all();
        return view('employees.edit', compact('employee','languages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeUpdateRequest $request, Employee $employee)
    {
        $employee->update($request->validated());
         $employee->languages()->sync($request->input('languages', []));
        return redirect()->route('employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
       public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index');
    }
}
