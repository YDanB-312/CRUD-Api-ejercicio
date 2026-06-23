<?php

namespace App\Http\Controllers\Api;

use App\Models\TrainingCenter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrainingCenterController extends Controller
{
    public function index()
    {
        $centers = TrainingCenter::included()->get();
        return $centers;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'location' => 'required|max:255'
        ]);

        $center = TrainingCenter::create($request->all());
        return $center;
    }

    public function show($id)
    {
        $center = TrainingCenter::included()->findOrFail($id);
        return $center;
    }

    public function update(Request $request, TrainingCenter $training_center)
    {
        $request->validate([
            'name' => 'required|max:255',
            'location' => 'required|max:255'
        ]);

        $training_center->update($request->all());
        return $training_center;
    }

    public function destroy(TrainingCenter $training_center)
    {
        $training_center->delete();
        return $training_center;
    }
}
