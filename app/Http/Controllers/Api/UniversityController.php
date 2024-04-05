<?php

namespace App\Http\Controllers\Api;

use App\Models\University;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class UniversityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $universities = University::with('country')->get();

        $universitiesData = [];
        foreach ($universities as $university) {
            $universitiesData[] = [
                'university_id' => $university->id,
                'university_name' => $university->university_name,
                'country_name' => $university->country->name,
                'country_id'=> $university->country_id,
                'city' => $university->city,
                'foundation_date' => $university->foundation_date,
                'website' => $university->website,
                'image_url' => $university->getLogoUrl(), // Get logo URL
            ];
        }

        return response()->json(['universities' => $universitiesData], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'university_name' => 'required|string',
            'country_id' => 'required|string',
            'city' => 'required|date',
            'foundation_date' => 'required|email',
            'image_url' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
    'university_name.required' => 'اسم الجامعة مطلوب.',
    'university_name.string' => 'يجب أن يكون اسم الجامعة سلسلة نصية.',

    
    'country_id.required' => 'معرف البلد مطلوب.',
    'country_id.string' => 'يجب أن يكون معرف البلد سلسلة نصية.',

    'city.required' => 'حقل المدينة مطلوب.',
    'city.date' => 'يجب أن يكون حقل المدينة تاريخًا صحيحًا.',

    'foundation_date.required' => 'تاريخ التأسيس مطلوب.',
    'foundation_date.email' => 'يجب أن يكون تاريخ التأسيس بتنسيق بريد إلكتروني صحيح.',

            'image_url.image' => 'يجب أن يكون الموقع عبارة عن ملف صورة.',
            'image_url.max' => 'يجب ألا يتجاوز حجم الصورة على الموقع 2 ميغابايت.', // Adjust the max file size as needed
]);


        // Create a new university instance
        $university = University::create([
            'university_name' => $request->university_name,
            'country_id' => $request->country_id,
            'city' => $request->city,
            'foundation_date' => $request->foundation_date,
            'website' => $request->website,
        ]);

        // Handle logo upload
        if ($request->hasFile('image_url')) {
            $logoFile = $request->file('image_url');
            $university->clearMediaCollection('logo'); // Clear existing media (if any)
            $university->setLogo($logoFile);
        }

        // Return a success response
        return response()->json(['message' => 'University created successfully'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $university = University::findOrFail($id);
        $universityData = [
            'university_name' => $university,
            'country_id' => $university->country_id,
            'image_url' => $university->getLogoUrl(),
        ];
        return response()->json($universityData, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $university = University::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'university_name' => 'required|string',
            'country_id' => 'required|integer|exists:countries,id',
            'city' => 'nullable|string',
            'foundation_date' => 'nullable|date',
            'website' => 'nullable|string',
            'image_url' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
            'university_name.required' => 'اسم الجامعة مطلوب.',
            'university_name.string' => 'يجب أن يكون اسم الجامعة نصًا.',
            'country_id.required' => 'معرف الدولة مطلوب.',
            'country_id.integer' => 'يجب أن يكون معرف الدولة عددًا صحيحًا.',
            'country_id.exists' => 'معرف الدولة غير صالح.',
            'city.string' => 'يجب أن يكون اسم المدينة نصًا.',
            'foundation_date.date' => 'يجب أن يكون تاريخ التأسيس تاريخًا صالحًا.',
            'website.string' => 'يجب أن يكون موقع الويب نصًا.',
            'image_url.image' => 'يجب أن يكون الملف صورة.',
            'image_url.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);



        University::where('id', '=', $id)
        ->when(
            $request->hasAny(['university_name', 'country_id', 'city', 'foundation_date', 'website']),
            function ($q) use ($request) {
                $q->update($request->only(['university_name', 'country_id', 'city', 'foundation_date', 'website']));
            }
        );

        // Handle logo update
        if ($request->hasFile('image_url')) {
            $logoFile = $request->file('image_url');
            $university->clearMediaCollection('logo'); // Clear existing logo
            $university->setLogo($logoFile);
        }
        // $updatedUniversity = [
        //     'id' => $university->id,
        //     'university_name' => $request->university_name ?? $university->university_name,
        //     'country_id' => $request->country_id ?? $university->country_id,
        //     'city' => $request->city ?? $university->city,
        //     'foundation_date' => $request->foundation_date ?? $university->foundation_date,
        //     'website' => $request->website ?? $university->website,
        //     'image_url' => $university->getImageUrl(), // Assuming you have implemented getImageUrl() method in your University model
        // ];
        return response()->json(['message' => 'University updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $university = University::findOrFail($id);
        $university->delete();
        return response()->json(['message' => 'University deleted successfully'], 200);
    }
}
