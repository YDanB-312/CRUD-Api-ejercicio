<?php

namespace App\Http\Controllers\Api;

use App\Models\CourseTeacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseTeacherController extends Controller
{
    public function index()
    {
        $courseTeachers = CourseTeacher::included()->get();
        return $courseTeachers;
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|max:255',
            'teacher_id' => 'required|max:255'
        ]);

        $courseTeacher = CourseTeacher::create($request->all());
        return $courseTeacher;
    }

    public function show($id)
    {
        $courseTeacher = CourseTeacher::included()->findOrFail($id);
        return $courseTeacher;
    }

    public function update(Request $request, CourseTeacher $course_teacher)
    {
        $request->validate([
            'course_id' => 'required|max:255',
            'teacher_id' => 'required|max:255'
        ]);

        $course_teacher->update($request->all());
        return $course_teacher;
    }

    public function destroy(CourseTeacher $course_teacher)
    {
        $course_teacher->delete();
        return $course_teacher;
    }
}
