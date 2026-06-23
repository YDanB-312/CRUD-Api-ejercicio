<?php

namespace App\Http\Controllers\Api;

use App\Models\Area;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::included()->get();
        return $areas;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        $area = Area::create($request->all());
        return $area;
    }

    public function show($id)
    {
        $area = Area::included()->findOrFail($id);
        return $area;
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        $area->update($request->all());
        return $area;
    }

    public function destroy(Area $area)
    {
        $area->delete();
        return $area;
    }
}
