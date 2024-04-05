<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('faculty')->get()->map(function ($department) {
            return [
                "department_id"=> $department->id,
                "department_name" => $department->department_name,
                 "description"=>$department->description,
                'faculty_id'=> $department->faculty_id,
                "faculty_name" => $department->faculty->faculty_name,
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
            'description' => 'nullable|string',
            'image_url' => 'nullable|image|max:2048', // يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت
        ], [
            'department_name.required' => 'اسم القسم مطلوب.',
            'department_name.string' => 'يجب أن يكون اسم القسم نصًا.',
            'faculty_id.required' => 'معرف الكلية مطلوب.',
            'faculty_id.integer' => 'يجب أن يكون معرف الكلية عددًا صحيحًا.',
            'description.string' => 'يجب أن تكون الوصف نصًا.',
            'image_url.image' => 'يجب أن يكون الملف صورة.',
            'image_url.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);

        $department = Department::create($request->all());

        if ($request->hasFile('image_url')) {
            $department->setDept($request->file('image_url'));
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

   
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $request->validate([
            'department_name' => 'sometimes|string',
            'faculty_id' => 'sometimes|integer',
            'description' => 'sometimes|string',
            'image_url' => 'sometimes|image|max:2048', // Adjust the max file size as needed
        ], [
            'department_name.string' => 'يجب أن يكون اسم القسم نصًا.',
            'faculty_id.integer' => 'يجب أن يكون معرف الكلية عددًا صحيحًا.',
            'description.string' => 'يجب أن يكون الوصف نصًا.',
            'image_url.image' => 'يجب أن يكون الملف صورة.',
            'image_url.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);
        Department::where('id', '=', $id)
            ->when(
                $request->hasAny(['department_name', 'faculty_id', 'description', 'image_url']),
                function ($q) use ($request) {
                    $q->update($request->only(['department_name', 'faculty_id', 'description']));
                }
            );

        if ($request->hasFile('image_url')) {
            $department->clearMediaCollection('dept');
            $department->setDept($request->file('image_url'));
        }

        // You can customize the response as needed
        // $updatedDepartment = [
        //     'id' => $department->id,
        //     'department_name' => $request->department_name ?? $department->department_name,
        //     'faculty_id' => $request->faculty_id ?? $department->faculty_id,
        //     'description' => $request->description ?? $department->description,
        //     'image_url' => $department->getDeptUrl(), // Assuming you have implemented getImageUrl() method in your Department model
        // ];
        return response()->json(['message' => 'department updated successfully'], 200);


    }


    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return response()->json(null, 204);
    }
}
