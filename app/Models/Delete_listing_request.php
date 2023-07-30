<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delete_listing_request extends Model
{
    use HasFactory;

    protected $guarded = false;

    public function get_listing(){
        return $this->hasOne(Listing::class, 'slug', 'listing_slug');
    }
}
