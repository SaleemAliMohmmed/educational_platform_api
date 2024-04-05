<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Course extends Model implements HasMedia
{
    use HasFactory ,InteractsWithMedia;
    protected $fillable = [
        'course_name',
        'department_id',
        'instructor_name',
        'credits',
        'syllabus',
        'paid',
        'price'
    ];

    // Define relationships here
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function registerMediaCollections(): void
    {
        // user image
        $this
            ->addMediaCollection('cour')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('cour')
                    ->width(450)
                    ->height(450)
                    ->quality(80);
                // ->nonOptimized()
                // ->orientation();
                // ->withManipulations(['orientation' => 'correct']);



                $this
                    ->addMediaConversion('cour')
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
    public function setCour($file)
    {
        $this->addMedia($file)
            ->usingName(str($this->course_name)->slug())
            ->toMediaCollection('thumb');
    }
    function getCourUrl()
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

    function getCourThumbUrl()
    {
        return $this->getFirstMedia('cour')?->getUrl('thumb');
    }

}
