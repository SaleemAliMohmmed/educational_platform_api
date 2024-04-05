<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Department extends Model implements HasMedia
{
    use HasFactory,InteractsWithMedia;
    protected $fillable = [
        'department_name',
        'faculty_id',
        'description',
    ];

    // Define relationships here
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }
    public function registerMediaCollections(): void
    {
        // user image
        $this
            ->addMediaCollection('dept')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('dept')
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
    public function setDept($file)
    {
        $this->addMedia($file)
            ->usingName(str($this->department_name)->slug())
            ->toMediaCollection('thumb');
    }
    function getDeptUrl()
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

    function getDeptThumbUrl()
    {
        return $this->getFirstMedia('dept')?->getUrl('thumb');
    }
}
