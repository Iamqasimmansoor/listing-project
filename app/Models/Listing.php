<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($listing) {
            // Generate the unique slug from the listing fullname
            $slug = \Str::slug($listing->fullname);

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
            $listing->slug = $slug;
            
        });
    }

    public function getPhotoNameAttribute()
    {
        $fullPath = $this->attributes['photo'];
        return basename($fullPath);
    }

    public function get_country(){
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function get_state(){
        return $this->hasOne(State::class, 'id', 'state_id');
    }

    public function get_city(){
        return $this->hasOne(City::class, 'id', 'city_id');
    }
}
