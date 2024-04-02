<?php

namespace App\Http\Controllers\Api;

use App\Models\Faculty;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faculties = Faculty::with('university')->get()->map(function ($faculty) {
            return [
                "faculty_id"=> $faculty->id,
                "faculty_name" => $faculty->faculty_name,
                "year_established" => $faculty->year_established,
                "contact_email" => $faculty->contact_email,
                'university_id'=> $faculty->university_id,
                'university_name'=> $faculty->university->university_name,
                'image_url' => $faculty->getFacultyUrl()
            ];
        });

        return response()->json(['faculties' => $faculties], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'faculty_name' => 'required|string',
            'university_id' => 'required|integer',
            'dean_name' => 'nullable|string',
            'year_established' => 'nullable|date',
            'contact_email' => 'nullable|email',
            'image' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
            'faculty_name.required' => 'اسم الكلية مطلوب.',
            'faculty_name.string' => 'يجب أن يكون اسم الكلية نصًا.',
            'university_id.required' => 'معرف الجامعة مطلوب.',
            'university_id.integer' => 'يجب أن يكون معرف الجامعة عددًا صحيحًا.',
            'dean_name.string' => 'يجب أن يكون اسم العميد نصًا.',
            'year_established.date' => 'يجب أن يكون تاريخ التأسيس تاريخًا صالحًا.',
            'contact_email.email' => 'يجب أن يكون البريد الإلكتروني صالحًا.',
            'image.image' => 'يجب أن يكون الملف صورة.',
            'image.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $faculty = Faculty::create($request->all());

        if ($request->hasFile('image')) {
            $faculty->setFaculty($request->file('image'));
        }

        return response()->json(['faculty' => $faculty], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $faculty = Faculty::findOrFail($id);
        return response()->json(['faculty' => $faculty, 'university_id'=> $faculty->university_id,'image_url' => $faculty->getFacultyUrl()], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $faculty = Faculty::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'faculty_name' => 'required|string',
            'university_id' => 'required|integer',
            'year_established' => 'sometimes|date',
            'contact_email' => 'sometimes|email',
            'image' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
            'faculty_name.required' => 'اسم الكلية مطلوب.',
            'faculty_name.string' => 'يجب أن يكون اسم الكلية نصًا.',
            'university_id.required' => 'معرف الجامعة مطلوب.',
            'university_id.integer' => 'يجب أن يكون معرف الجامعة عددًا صحيحًا.',
            'year_established.date' => 'يجب أن يكون تاريخ التأسيس تاريخًا صالحًا.',
            'contact_email.email' => 'يجب أن يكون البريد الإلكتروني صالحًا.',
            'image.image' => 'يجب أن يكون الملف صورة.',
            'image.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $faculty->update($request->all());

        if ($request->hasFile('image')) {
            $faculty->clearMediaCollection('faculty');
            $faculty->setImage($request->file('image'));
        }

        return response()->json(['faculty' => $faculty, 'image_url' => $faculty->getFacultyUrl()], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();
        return response()->json(null, 204);
    }
}
