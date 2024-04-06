<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Faculty extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $fillable = [
        'faculty_name',
        'university_id',
        'year_established',
        'contact_email',
    ];

    // Define relationships here
    public function university()
    {
        return $this->belongsTo(University::class);
    }
    public function registerMediaCollections(): void
    {
        // user image
        $this
            ->addMediaCollection('faculty')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('faculty')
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
    public function setFaculty($file)
    {
        $this->addMedia($file)
            ->usingName(str($this->faculty_name)->slug())
            ->toMediaCollection('faculty');
    }
    function getFacultyUrl()
    {

        $media = $this->getFirstMedia('faculty');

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

    function getFacultyThumbUrl()
    {
        return $this->getFirstMedia('faculty')?->getUrl('thumb');
    }

}
