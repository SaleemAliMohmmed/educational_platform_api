<?php

namespace App\Http\Controllers\Api;

use App\Models\Country;
// use Illuminate\Http\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    //  public function __construct() {
    //       $this->middleware('auth:sanctum')->except(['index', 'show']);
    //   } 
    
    public function index()
    {
        //return auth()->user();
        $countries = Country::all()->map(function ($country) {
            return [
                'id' => $country->id,
                'name' => $country->name,
                'image_url' => $country->getFlagUrl(), // Assuming you have implemented getFlagUrl() method in your Country model
            ];
        });

        return response()->json(['countries' => $countries], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   
    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|unique:countries,name',
            // 'image_url' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'يجب أن يكون الاسم نصًا.',
            'name.unique' => 'الاسم موجود بالفعل.',
            // 'image_url.image' => 'يجب أن يكون الملف من نوع صورة.',
            // 'image_url.mimes' => 'يجب أن يكون الملف من نوع JPEG أو PNG أو JPG أو GIF.',
            // 'image_url.max' => 'حجم الملف يجب أن لا يتجاوز 2048 كيلوبايت.',
        ]);


        $country = new Country;
        $country->name = $request->input('name');

        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $country->clearMediaCollection('flag'); // Clear existing media (if any)
            $country->setFlag($file); // Add new media
            // Log::info('New flag URL: ' . $country->getFlagUrl('flag'));
        }

        try {
            $country->saveOrFail();
            return response()->json(['message' => "Country has been added successfully!"], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $country = Country::findOrFail($id);
        $countryData = [
            'id' => $country->id,
            'name' => $country->name,
            'image_url' => $country->getFlagUrl(), // Assuming you have implemented getFlagUrl() method in your Country model
            // Add other fields as needed
        ];
        return response()->json(['country' => $countryData], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);
        $request->validate([
            'name' => 'sometimes|string',
        ], [
            'name.string' => 'يجب أن يكون اسم الدولة نصًا.',
        ]);
        Country::where('id', '=', $id)
            ->when(
                $request->hasAny(['name']),
                function ($q) use ($request) {
                     $q->update($request->only(['name']));
               
                }
            );
        if ($request->hasFile('image_url')) {
            $country->clearMediaCollection('faculty');
            $country->setFlag($request->file('image_url'));
        }
        return response()->json(['message' => 'country updated successfully'], 200);
        
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();
        return response()->json(null, 204);
    }
}
