<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('faculty')->all()->map(function ($department) {
            return [
                'department' => $department,
                'faculty_id'=> $department->faculty_id,
                'image_url' => $department->getDeptUrl()
            ];
        });

        return response()->json(['departments' => $departments], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required|string',
            'faculty_id' => 'required|integer',
            'department_head' => 'nullable|string',
            'description' => 'nullable|string',
            'dept' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ]);

        $department = Department::create($request->all());

        if ($request->hasFile('dept')) {
            $department->setDept($request->file('dept'));
        }

        return response()->json(['department' => $department], 201);
    }

    public function show(string $id)
    {
        $department = Department::findOrFail($id);
        $imageUrl = $department->getDeptUrl();

        return response()->json([
            'department' => $department,
            'faculty_id'=>$department->faculty_id,
            'image_url' => $imageUrl,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'department_name' => 'required|string',
            'faculty_id' => 'required|integer',
            'department_head' => 'required|string',
            'description' => 'nullable|string',
            'dept' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ]);

        $department = Department::findOrFail($id);
        $department->update($request->all());

        if ($request->hasFile('dept')) {
            $department->clearMediaCollection('dept');
            $department->setDept($request->file('dept'));
        }

        return response()->json(['department' => $department], 200);
    }

    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return response()->json(null, 204);
    }
}
