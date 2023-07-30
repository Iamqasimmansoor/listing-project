<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Approve_listing_request extends Model
{
    use HasFactory;

    protected $guarded = false;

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
