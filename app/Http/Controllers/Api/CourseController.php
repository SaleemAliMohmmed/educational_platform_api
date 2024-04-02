<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('department')->all();

        $coursesWithImageUrls = $courses->map(function ($course) {
            return [
                'course' => $course,
                'department_id'=> $course->department_id,
                'image_url' => $course->getCourUrl(),
            ];
        });

        return response()->json(['courses' => $coursesWithImageUrls], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_name' => 'required|string',
            'department_id' => 'required|integer',
            'instructor_name' => 'nullable|string',
            'credits' => 'required|integer',
            'syllabus' => 'nullable|string',
            'cour' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ]);

        $course = Course::create($request->all());

        if ($request->hasFile('cour')) {
            $course->setCour($request->file('cour'));
        }

        return response()->json(['course' => $course], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::findOrFail($id);

        return response()->json(['course' => $course,
            'department_id' => $course->department_id,'image_url' => $course->getCourUrl()], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'course_name' => 'required|string',
            'department_id' => 'required|integer',
            'instructor_name' => 'required|string',
            'credits' => 'required|integer',
            'syllabus' => 'nullable|string',
            'cour' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ]);

        $course->update($request->all());

        if ($request->hasFile('cour')) {
            $course->clearMediaCollection('cour');
            $course->setCour($request->file('cour'));
        }

        return response()->json(['course' => $course], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json(null, 204);
    }
}
