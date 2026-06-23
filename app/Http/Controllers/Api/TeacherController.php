<?php

namespace App\Http\Controllers\Api;

use App\Models\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::included()->get();
        return $teachers;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255|unique:teachers',
            'area_id' => 'required|max:255',
            'training_center_id' => 'required|max:255'
        ]);

        $teacher = Teacher::create($request->all());
        return $teacher;
    }

    public function show($id)
    {
        $teacher = Teacher::included()->findOrFail($id);
        return $teacher;
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255|unique:teachers,email,'.$teacher->id,
            'area_id' => 'required|max:255',
            'training_center_id' => 'required|max:255'
        ]);

        $teacher->update($request->all());
        return $teacher;
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return $teacher;
    }
}
