<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Country extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $fillable = [
        'name',
    ];
    public function registerMediaCollections(): void
    {
        // user image
        $this
            ->addMediaCollection('flag')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('flag')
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
    public function setFlag($file)
    {
        $this->addMedia($file)
            ->usingName(str($this->name)->slug())
            ->toMediaCollection('flag');
    }
    function getFlagUrl()
    {
        return $this->getFirstMedia('flag')?->getUrl('flag');
    }

    function getFlagThumbUrl()
    {
        return $this->getFirstMedia('flag')?->getUrl('thumb');
    }


}
