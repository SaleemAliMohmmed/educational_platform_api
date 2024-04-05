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
        $courses = Course::with('department')->get();

        $coursesWithImageUrls = $courses->map(function ($course) {
            return [
                'couser_id'=> $course->id,
                'course_name' => $course->course_name,
                'department_id' => $course->department_id,
                'department_name'=> $course->department->department_name,
                'instructor_name' => $course->instructor_name,
                'credits' => $course->credits,
                'syllabus' => $course->syllabus,
                'paid' => $course->paid,
                'price' => $course->price,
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
            'cour' => 'nullable|image|max:2048', // يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت
            'paid'=> 'required|boolean',
            'price'=> ' required_if:paid,1|numeric',
        ], [
            'course_name.required' => 'اسم الدورة مطلوب.',
            'course_name.string' => 'يجب أن يكون اسم الدورة نصًا.',
            'department_id.required' => 'معرف القسم مطلوب.',
            'department_id.integer' => 'يجب أن يكون معرف القسم عددًا صحيحًا.',
            'instructor_name.string' => 'يجب أن يكون اسم المدرب نصًا.',
            'credits.required' => 'عدد الساعات مطلوب.',
            'credits.integer' => 'يجب أن يكون عدد الساعات عددًا صحيحًا.',
            'syllabus.string' => 'يجب أن يكون المنهج نصًا.',
            'cour.image' => 'يجب أن يكون الملف صورة.',
            'cour.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
            'price.required_if' => 'حقل السعر مطلوب عندما يتم الدفع.',
            'price.numeric' => 'يجب أن يكون السعر عددًا.',
        ]);


        $course = Course::create($request->all());

        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $course->setCour($file); // Add new media
            // Log::info('New flag URL: ' . $country->getFlagUrl('flag'));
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
            'department_id' => $course->department_id, 'image_url' => $course->getCourUrl()], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $request->validate([
            'course_name' => 'sometimes|string',
            'department_id' => 'sometimes|integer',
            'instructor_name' => 'sometimes|string',
            'credits' => 'sometimes|integer',
            'syllabus' => 'nullable|string',
            'image_url' => 'nullable|image|max:2048', // يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت
            'paid' => 'sometimes|boolean',
            'price' => ' required_if:paid,1|numeric',
        ], [
            'course_name.string' => 'يجب أن يكون اسم الدورة نصًا.',
            'department_id.integer' => 'يجب أن يكون معرف القسم عددًا صحيحًا.',
            'instructor_name.string' => 'يجب أن يكون اسم المدرب نصًا.',
            'credits.integer' => 'يجب أن يكون عدد الساعات عددًا صحيحًا.',
            'syllabus.string' => 'يجب أن يكون المنهج نصًا.',
            'image_url.image' => 'يجب أن يكون الملف صورة.',
            'image_url.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);

        Course::where('id', '=', $id)
            ->when(
                $request->hasAny(['course_name', 'department_id', 'instructor_name', 'credits', 'syllabus', 'image_url', 'paid', 'price']),
                function ($q) use ($request) {
                    $q->update($request->only(['course_name', 'department_id', 'instructor_name', 'credits', 'syllabus', 'paid', 'price']));
                }
            );

        if ($request->hasFile('image_url')) {
            $course->clearMediaCollection('cour');
            $course->setCour($request->file('image_url'));
        }

        // You can customize the response as needed
        // $updatedCourse = [
        //     'id' => $course->id,
        //     'course_name' => $request->course_name ?? $course->course_name,
        //     'department_id' => $request->department_id ?? $course->department_id,
        //     'instructor_name' => $request->instructor_name ?? $course->instructor_name,
        //     'credits' => $request->credits ?? $course->credits,
        //     'syllabus' => $request->syllabus ?? $course->syllabus,
        //     'image_url' => $course->getCourUrl(), // Assuming you have implemented getImageUrl() method in your Course model
        //     'paid' => $request->paid ?? $course->paid,
        //     'price' => $request->price ?? $course->price,
        // ];

        return response()->json(['message' => 'course updated successfully'], 200);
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
