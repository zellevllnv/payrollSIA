<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Payroll/Index', [
            'payroll' => Payroll::with('employee')->orderBy('period_start', 'desc')->get(),
            'employees' => Employee::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Payroll/Create', [
            'employees' => Employee::where('status', 'active')->orderBy('last_name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'base_salary' => 'required|numeric|min:0',
            'status' => 'required|in:draft,approved,paid',
        ]);
        $validated['total_allowances'] = 0;
        $validated['total_deductions'] = 0;
        $validated['gross_pay'] = $validated['base_salary'];
        $validated['net_pay'] = $validated['base_salary'];
        Payroll::create($validated);

        return redirect()->route('payroll.index')->with('success', 'Payroll created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Inertia::render('Payroll/Show', [
            'payroll' => Payroll::with('employee')->findOrFail($id)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return Inertia::render('Payroll/Edit', [
            'payroll' => Payroll::findOrFail($id),
            'employees' => Employee::where('status', 'active')->orderBy('last_name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'base_salary' => 'required|numeric|min:0',
            'status' => 'required|in:draft,approved,paid',
        ]);
        $payroll = Payroll::findOrFail($id);
        $allowances = (float) $payroll->total_allowances;
        $deductions = (float) $payroll->total_deductions;
        $validated['gross_pay'] = (float) $validated['base_salary'] + $allowances;
        $validated['net_pay'] = $validated['gross_pay'] - $deductions;
        $payroll->update($validated);

        return redirect()->route('payroll.index')->with('success', 'Payroll updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Payroll::findOrFail($id)->delete();
        return redirect()->route('payroll.index')->with('success', 'Payroll deleted successfully');
    }
}
