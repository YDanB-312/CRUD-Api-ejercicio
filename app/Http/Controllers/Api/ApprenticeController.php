<?php

namespace App\Http\Controllers\Api;

use App\Models\Apprentice;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApprenticeController extends Controller
{
    public function index()
    {
        $apprentices = Apprentice::included()->get();
        return $apprentices;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'cell_number' => 'required|max:255',
            'course_id' => 'required|max:255',
            'computer_id' => 'required|max:255'
        ]);

        $apprentice = Apprentice::create($request->all());
        return $apprentice;
    }

    public function show($id)
    {
        $apprentice = Apprentice::included()->findOrFail($id);
        return $apprentice;
    }

    public function update(Request $request, Apprentice $apprentice)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'cell_number' => 'required|max:255',
            'course_id' => 'required|max:255',
            'computer_id' => 'required|max:255'
        ]);

        $apprentice->update($request->all());
        return $apprentice;
    }

    public function destroy(Apprentice $apprentice)
    {
        $apprentice->delete();
        return $apprentice;
    }
}
