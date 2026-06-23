<?php

namespace App\Http\Controllers\Api;

use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::included()->get();
        return $courses;
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_number' => 'required|max:255',
            'day' => 'required|max:255',
            'area_id' => 'required|max:255',
            'training_center_id' => 'required|max:255'
        ]);

        $course = Course::create($request->all());
        return $course;
    }

    public function show($id)
    {
        $course = Course::included()->findOrFail($id);
        return $course;
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'course_number' => 'required|max:255',
            'day' => 'required|max:255',
            'area_id' => 'required|max:255',
            'training_center_id' => 'required|max:255'
        ]);

        $course->update($request->all());
        return $course;
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return $course;
    }
}
