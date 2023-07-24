<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = false;

    public function getImageNameAttribute()
    {
        $fullPath = $this->attributes['image'];
        return basename($fullPath);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            // Generate the unique slug from the blog title
            $slug = \Str::slug($blog->title);

            // Check if the generated slug already exists in the database
            $count = static::where('slug', $slug)->count();

            // If a slug with the same value already exists, append a number to make it unique
            if ($count > 0) {
                $max = static::where('slug', 'like', $slug . '-%')->max('slug');
                if ($max) {
                    $maxNumber = intval(substr($max, strrpos($max, '-') + 1));
                    $slug .= '-' . ($maxNumber + 1);
                } else {
                    $slug .= '-2';
                }
            }

            // Set the unique slug in the model before saving it to the database
            $blog->slug = $slug;
            
        });
    }
}
