<?php
// app/Http/Controllers/UniversityController.php
namespace App\Http\Controllers;

use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::with('admin')->get();
        // dd($universities->toArray());
        return view('universities.index', compact('universities'));
    }

    public function create()
    {
        return view('universities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|string|min:6',
        ]);

        // 1. Create University Admin user
        $uniAdmin = User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'password' => Hash::make($request->admin_password),
            'role' => 'uniadmin',
        ]);

        // 2. Create University and link with that user
        University::create([
            'name' => $request->name,
            'location' => $request->location,
            'user_id' => $uniAdmin->id,
        ]);

        return redirect()->route('universities.index')->with('success', 'University created with Admin successfully.');
    }


    public function show(University $university)
    {
        return view('universities.show', compact('university'));
    }

    public function edit(University $university)
    {
        return view('universities.edit', compact('university'));
    }

    public function update(Request $request, University $university)
    {
        // Validate request
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'admin_email' => 'required|email|unique:users,email,' . $university->user_id,
        ]);

        // Update university details
        $university->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        // Update university admin (user) email
        if ($university->admin) {
            $university->admin->update([
                'email' => $request->admin_email,
            ]);
        }

        return redirect()->route('universities.index')
                        ->with('success', 'University updated successfully!');
    }


    public function destroy(University $university)
    {
        $university->delete();

        return redirect()->route('universities.index')->with('success', 'University deleted successfully.');
    }
}

