<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        return Pet::with('owner')->get();
    }

    public function show($id)
    {
        return Pet::with('owner')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $pet = Pet::create($request->all());
        return response()->json($pet, 201);
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->update($request->all());
        return response()->json($pet);
    }

    public function destroy($id)
    {
        Pet::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
