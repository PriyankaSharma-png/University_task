<?php
// app/Http/Controllers/CourseController.php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'superadmin') {
            $courses = Course::with('department.university')->get(); // show all courses
        } else {
            $uni_id =  University::where('user_id',Auth::user()->id)->value('id');
            $courses = Course::whereHas('department', function ($q) use ($uni_id) {
                $q->where('university_id', $uni_id);
            })->with('department')->get();
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Superadmins cannot create courses.');
        }

        $uni_id =  University::where('user_id',Auth::user()->id)->value('id');
        $departments = Department::where('university_id', $uni_id)->get();


        return view('courses.create', compact('departments'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Superadmins cannot create courses.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        Course::create($request->only('name', 'department_id'));

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Superadmins cannot edit courses.');
        }

        $uni_id =  University::where('user_id',Auth::user()->id)->pluck('id');
        $departments = Department::where('university_id', $uni_id)->get();

        return view('courses.edit', compact('course', 'departments'));
    }

    public function update(Request $request, Course $course)
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Superadmins cannot update courses.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $course->update($request->only('name', 'department_id'));

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        if (Auth::user()->role === 'superadmin') {
            abort(403, 'Superadmins cannot delete courses.');
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
