<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Course;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show all users (Superadmin = all, UniAdmin = only their users)
    public function index()
    {
        if (Auth::user()->role === 'superadmin') {
            $users = User::whereIn('role',['student','faculty'])->get();
        } else {
            $uniId = University::where('user_id', Auth::id())->value('id');
            $users = User::where('universityId', $uniId)
                        ->get();
        }

        return view('users.index', compact('users'));
    }

    // Show create form
    public function create()
    {
        if (Auth::user()->role === 'superadmin') {
            return redirect()->route('users.index')->with('error', 'Superadmin cannot create users.');
        }

        return view('users.create');
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $uniId = University::where('user_id', Auth::id())->value('id');
// dd($uniId);
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'student',
            'universityId' => $uniId,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    // Edit user (assign departments/courses)
    public function edit(User $user)
    {
        if (Auth::user()->role === 'superadmin') {
            return redirect()->route('users.index')->with('error', 'Superadmin cannot edit users.');
        }

        $uniId = University::where('user_id', Auth::id())->value('id');



        return view('users.edit', compact('user'));
    }

    // Update user (attach departments & courses)
    public function update(Request $request, User $user)
    {
         $request->validate([
            'role' => 'required|in:student,faculty',
        ]);

        // Update user role
        $user->role = $request->role;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User role updated successfully.');
    }

    // Delete user
    public function destroy(User $user)
    {
        if (Auth::user()->role === 'superadmin') {
            return redirect()->route('users.index')->with('error', 'Superadmin cannot delete users.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}
