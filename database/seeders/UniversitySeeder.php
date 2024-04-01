<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Path to the JSON file
        $filePath = storage_path('json/world_universities_and_domains.json');

        // Check if the file exists
        // if (File::exists($filePath)) {
            // Read the JSON file
            $jsonData = File::get($filePath);

            // Decode the JSON data
            $universitiesData = json_decode($jsonData, true);

            // Check if decoding was successful
            if ($universitiesData !== null) {
                // Loop through each university entry
                foreach ($universitiesData as $university) {
                    // Access individual attributes of the university
                    if ($university['alpha_two_code'] =="QA") {
                        $name = $university['name'];
                        $domains = $university['domains'];
                        $webPages = $university['web_pages'];
                        $country = $university['country'];
                        $alphaTwoCode = $university['alpha_two_code'];
                        $stateProvince = $university['state-province'];

                        // Insert data into the database
                        DB::table('universities')->insert([
                            'university_name' => $name,
                            'country' => $country,
                            'website' => $webPages[0], // Assuming only one web page is provided
                            'city' => $alphaTwoCode, // Not sure if 'city' is the correct field for alpha_two_code

                        ]);
                    }
                }
            } else {
                echo "Error decoding JSON data.\n";
            }
        } 
    
}
