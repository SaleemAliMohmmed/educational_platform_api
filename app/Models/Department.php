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
        'department_head',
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
            ->usingName(str($this->name)->slug())
            ->toMediaCollection('dept');
    }
    function getDeptUrl()
    {
        return $this->getFirstMedia('dept')?->getUrl('dept');
    }

    function getDeptThumbUrl()
    {
        return $this->getFirstMedia('dept')?->getUrl('thumb');
    }
}
