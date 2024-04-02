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
            'dept' => 'nullable|image|max:2048', // يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت
        ], [
            'department_name.required' => 'اسم القسم مطلوب.',
            'department_name.string' => 'يجب أن يكون اسم القسم نصًا.',
            'faculty_id.required' => 'معرف الكلية مطلوب.',
            'faculty_id.integer' => 'يجب أن يكون معرف الكلية عددًا صحيحًا.',
            'department_head.string' => 'يجب أن يكون رئيس القسم نصًا.',
            'description.string' => 'يجب أن تكون الوصف نصًا.',
            'dept.image' => 'يجب أن يكون الملف صورة.',
            'dept.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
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
        ], [
            'department_name.required' => 'اسم القسم مطلوب.',
            'department_name.string' => 'يجب أن يكون اسم القسم نصًا.',
            'faculty_id.required' => 'معرف الكلية مطلوب.',
            'faculty_id.integer' => 'يجب أن يكون معرف الكلية عددًا صحيحًا.',
            'department_head.required' => 'اسم رئيس القسم مطلوب.',
            'department_head.string' => 'يجب أن يكون رئيس القسم نصًا.',
            'description.string' => 'يجب أن يكون الوصف نصًا.',
            'dept.image' => 'يجب أن يكون الملف صورة.',
            'dept.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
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
