<?php

namespace App\Http\Controllers\Api;

use App\Models\Computer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComputerController extends Controller
{
    public function index()
    {
        $computers = Computer::included()->get();
        return $computers;
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|max:255',
            'brand' => 'required|max:255'
        ]);

        $computer = Computer::create($request->all());
        return $computer;
    }

    public function show($id)
    {
        $computer = Computer::included()->findOrFail($id);
        return $computer;
    }

    public function update(Request $request, Computer $computer)
    {
        $request->validate([
            'number' => 'required|max:255',
            'brand' => 'required|max:255'
        ]);

        $computer->update($request->all());
        return $computer;
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();
        return $computer;
    }
}
