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
                'logo_url' => $university->getLogoUrl(), // Get logo URL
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
            'faculty_name' => 'required|string',
            'university_id' => 'required|integer',
            'dean_name' => 'required|string',
            'year_established' => 'required|date',
            'contact_email' => 'required|email',
            'image' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
            'faculty_name.required' => 'اسم الكلية مطلوب.',
            'faculty_name.string' => 'يجب أن يكون اسم الكلية نصًا.',
            'university_id.required' => 'معرف الجامعة مطلوب.',
            'university_id.integer' => 'يجب أن يكون معرف الجامعة عددًا صحيحًا.',
            'dean_name.required' => 'اسم العميد مطلوب.',
            'dean_name.string' => 'يجب أن يكون اسم العميد نصًا.',
            'year_established.required' => 'تاريخ التأسيس مطلوب.',
            'year_established.date' => 'يجب أن يكون تاريخ التأسيس تاريخًا صالحًا.',
            'contact_email.required' => 'البريد الإلكتروني مطلوب.',
            'contact_email.email' => 'يجب أن يكون البريد الإلكتروني صالحًا.',
            'image.image' => 'يجب أن يكون الملف صورة.',
            'image.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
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
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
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
            'logo_url' => $university->getLogoUrl(),
        ];
        return response()->json($universityData, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'university_name' => 'required|string',
            'country_id' => 'required|integer|exists:countries,id',
            'city' => 'nullable|string',
            'foundation_date' => 'nullable|date',
            'website' => 'nullable|string',
            'logo' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ], [
            'university_name.required' => 'اسم الجامعة مطلوب.',
            'university_name.string' => 'يجب أن يكون اسم الجامعة نصًا.',
            'country_id.required' => 'معرف الدولة مطلوب.',
            'country_id.integer' => 'يجب أن يكون معرف الدولة عددًا صحيحًا.',
            'country_id.exists' => 'معرف الدولة غير صالح.',
            'city.string' => 'يجب أن يكون اسم المدينة نصًا.',
            'foundation_date.date' => 'يجب أن يكون تاريخ التأسيس تاريخًا صالحًا.',
            'website.string' => 'يجب أن يكون موقع الويب نصًا.',
            'logo.image' => 'يجب أن يكون الملف صورة.',
            'logo.max' => 'يجب أن يكون حجم الملف صورة أقل من 2048 كيلوبايت.',
        ]);


        $university = University::findOrFail($id);

        // Update university data
        $university->update($validator->validated());

        // Handle logo update
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $university->clearMediaCollection('logo'); // Clear existing logo
            $university->setLogo($logoFile);
        }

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
