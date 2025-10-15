<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        return Owner::with('pets')->get();
    }

    public function show($id)
    {
        return Owner::with('pets')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $owner = Owner::create($request->all());
        return response()->json($owner, 201);
    }

    public function update(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);
        $owner->update($request->all());
        return response()->json($owner);
    }

    public function destroy($id)
    {
        Owner::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
