<?php

namespace App\Models;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class University extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $fillable = [
        'university_name',
        'country_id',
        'city',
        'foundation_date',
        'website',
    ];

    // Define relationships here
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function registerMediaCollections(): void
    {
        // user image
        $this
            ->addMediaCollection('logo')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('logo')
                    ->width(450)
                    ->height(450)
                    ->quality(80);
                // ->nonOptimized()
                // ->orientation();

                // ->withManipulations(['orientation' => 'correct']);



                $this
                    ->addMediaConversion('thumb')
                    ->width(168)
                    ->height(168)
                    // ->nonOptimized()
                    ->sharpen(10);
                // ->orientation();


                $this
                    ->addMediaConversion('placeholder')
                    ->width(16)
                    ->height(16)
                    // ->nonOptimized()
                    // ->orientation()
                    ->blur(8);
            });
    }
    public function setLogo($file)
    {
        $media = $this->addMedia($file)
        ->usingName(Str::slug($this->university_name)) // Assuming $this->university_name is the name of the model attribute holding the university name
        ->toMediaCollection('thumb');
        // $this->addMedia($file)
        //     ->usingName(str($this->university_name)->slug())
        //     ->toMediaCollection('thumb');
    }
    
    function getLogoUrl()
    {
        $media = $this->getFirstMedia('thumb');

        // Check if media exists
        if ($media) {
            // Return the URL of the media
            return $media->getUrl();
        } else {
            // Return a default URL or null if no media found
            return null;
        }
        // return $this->getFirstMedia('thumb')?->getUrl('thumb');
    }

    function getLogoThumbUrl()
    {
        return $this->getFirstMedia('logo')?->getUrl('thumb');
    }


}
