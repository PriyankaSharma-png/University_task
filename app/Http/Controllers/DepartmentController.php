<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'superadmin') {
            $departments = Department::with('university')->get();
        } elseif ($user->role === 'uniadmin') {
            $departments = Department::with('university')
                ->where('university_id', $user->university->id)
                ->get();
        } else {
            abort(403, 'Unauthorized');
        }

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Super Admin cannot create departments');
        }
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $uni_id = University::where('user_id',Auth::user()->id)->value('id');

        Department::create([
            'name' => $request->name,
            'university_id' => $uni_id,
        ]);

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Super Admin cannot create departments');
        }
        $user = Auth::user();
        $universities = collect([$user->university]);
        return view('departments.edit', compact('department', 'universities'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
        ]);

        $department->update([
            'name' => $request->name,
            'university_id' => $request->university_id,
        ]);

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
