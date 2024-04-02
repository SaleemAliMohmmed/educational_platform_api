<?php

namespace App\Http\Controllers\Api;

use App\Models\University;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
                'id' => $university->id,
                'university_name' => $university->university_name,
                'country' => $university->country->name,
                'country_id'=>$universities->country_id,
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
        $request->validate([
            'university_name' => 'required|string',
            'country_id' => 'required|integer|exists:countries,id',
            'city' => 'nullable|string',
            'foundation_date' => 'nullable|date',
            'website' => 'nullable|string',
            'logo' => 'nullable|image|max:2048', // Adjust the max file size as needed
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
        $validatedData =$request->validate([
            'university_name' => 'sometimes|string',
            'country_id' => 'sometimes|integer',
            'city' => 'sometimes|string',
            'foundation_date' => 'sometimes|date',
            'website' => 'nullable|string',
            'logo' => 'nullable|image|max:2048', // Adjust the max file size as needed
        ]);

        $university = University::findOrFail($id);

        // Update university data
        $university->update($validatedData);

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
